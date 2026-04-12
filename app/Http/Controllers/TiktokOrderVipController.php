<?php
// app/Http/Controllers/TiktokOrderVipController.php
namespace App\Http\Controllers;

use App\Models\TiktokOrderVip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;


class TiktokOrderVipController extends Controller
{
    /**
     * Regex hợp lệ cho các dạng link TikTok phổ biến:
     * - https://www.tiktok.com/@user/video/1234567890123456789
     * - https://vm.tiktok.com/XXXX/
     * - https://vt.tiktok.com/XXXX/
     * - https://www.tiktok.com/t/XXXX/
     * - https://m.tiktok.com/v/1234567890.html
     * Cho phép có query string phía sau.
     */
    private const TIKTOK_LINK_REGEX =
    '/^https?:\/\/(?:(?:www\.)?tiktok\.com\/@[\w.\-]+\/video\/\d+(?:[\/\?#].*)?'
        . '|(?:vm|vt)\.tiktok\.com\/[A-Za-z0-9._-]+\/?(?:\?.*)?'
        . '|(?:www\.)?tiktok\.com\/t\/[A-Za-z0-9._-]+\/?(?:\?.*)?'
        . '|m\.tiktok\.com\/v\/\d+\.html(?:\?.*)?)$/i';

    public function create()
    {
        // Không cần orderTypes nữa, chỉ trả view
        return view('tiktok_orders_vip.create');
    }

    public function store(Request $request)
    {
        // namhp: fix issue 29-10-2026
        // return $request; die;
        if (!Auth::check()) {
            return redirect()->route('login')->with('warning', 'Vui lòng đăng nhập để đặt đơn VIP.');
        }

        // Đơn giá (xu/view)
        $unitXu = 0.5;

        // Lấy số dư (coin) hiện tại
        $user = \App\Models\User::find(Auth::id());
        $currentCoin = (float) ($user->coin ?? 0);

        // Tính số view tối đa có thể đặt theo số dư
        $maxQtyByBalance = (int) floor($currentCoin / $unitXu); // ví dụ 100 xu => max 200 view

        // Chuẩn hóa input
        $link     = trim((string) $request->input('link', ''));
        $quantity = (int) $request->input('quantity', 0);
        $country  = $request->input('country');

        // Validate (max phụ thuộc số dư)
        $request->validate([
            'link'     => ['required', 'string', 'max:255', 'regex:' . self::TIKTOK_LINK_REGEX],
            'quantity' => [
                'required',
                'integer',
                'min:100',
                // Nếu số dư không đủ để đặt tối thiểu 100 view, ép max = 0 để fail rule
                'max:' . max($maxQtyByBalance, 0),
            ],
            'country'  => ['nullable', 'string', 'max:255'],
        ], [
            'link.regex'    => 'Link TikTok không hợp lệ.',
            'link.required' => 'Vui lòng nhập link TikTok.',
            'quantity.min'  => 'Số view tối thiểu là 100.',
            'quantity.max'  => $maxQtyByBalance >= 100
                ? "Số dư không đủ. Tối đa bạn có thể đặt là {$maxQtyByBalance} view theo số dư hiện tại."
                : "Số dư không đủ. Bạn không đủ xu để đặt tối thiểu 100 view.",
        ]);

        // Tính tổng xu
        $totalXu = (float) ($quantity * $unitXu);

        try {
            DB::beginTransaction();

            // Khóa user để trừ xu an toàn
            $user = \App\Models\User::where('id', Auth::id())->lockForUpdate()->first();
            $currentCoin = (float) ($user->coin ?? 0);

            if ($currentCoin < $totalXu) {
                DB::rollBack();
                // Thêm cảnh báo chi tiết (phòng khi user đổi số lượng sau client-side)
                return back()
                    ->withInput()
                    ->withErrors([
                        'quantity' => 'Số dư không đủ. Cần ~ ' . rtrim(rtrim(number_format($totalXu, 2, '.', ''), '0'), '.') . ' xu, bạn còn ' . rtrim(rtrim(number_format($currentCoin, 2, '.', ''), '0'), '.') . ' xu.',
                    ]);
            }

            // Trừ xu
            $user->coin = $currentCoin - $totalXu;
            $user->save();

            // Tạo đơn
            $order = TiktokOrderVip::create([
                'user_id'   => $user->id,
                'link'      => $link,
                'country'   => $country ?: null,
                'order_id'  => null,
                'quantity'  => $quantity,
                'used_coin' => $totalXu, // ví dụ 30.5
            ]);

            DB::commit();

            $totalFmt = rtrim(rtrim(number_format($totalXu, 2, '.', ''), '0'), '.');
            return redirect()
                ->route('tiktok-orders-vip.create')
                ->with('success', "Tạo đơn VIP thành công! Đã trừ ~ {$totalFmt} xu.");
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Create VIP order failed', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
            ]);
            return back()
                ->withInput()
                ->withErrors(['general' => 'Có lỗi xảy ra khi tạo đơn VIP. Vui lòng thử lại.']);
        }
    }

    public function history(Request $request)
    {
        $orders = \App\Models\TiktokOrderVip::query()
            ->where('user_id', \Illuminate\Support\Facades\Auth::id())
            ->latest('id')
            ->paginate(20);

        return view('tiktok_orders_vip.history', compact('orders'));
    }
}
