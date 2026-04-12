<?php
// app/Http/Controllers/UpgradeController.php
namespace App\Http\Controllers;

use App\Models\Topup;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UpgradeController extends Controller
{
    public function __construct()
    {
        // Chỉ yêu cầu login cho các action cần
        $this->middleware('auth')->only(['index', 'store']);
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $defaultAmount = 10000;
        $transferNote  = "30s_{$user->id}_{$defaultAmount}";

        return view('upgrade', compact('user', 'defaultAmount', 'transferNote')
            + [
                'zaloPhone' => env('ZALO_SUPPORT_PHONE', '+84 948 924 773'),
                'gmail' => env('SUPPORT_GMAIL', 'toan77770411@gmail.com')
            ]);
    }

    public function store(Request $request)
    {
        $allowed = [10000, 50000, 100000, 300000, 1000000, 5000000];
        $request->validate([
            'amount_vnd' => ['required', 'integer', 'in:' . implode(',', $allowed)],
        ]);

        $user   = $request->user();
        $amount = (int) $request->input('amount_vnd');

        $cooldown = 0; // phút
        $lastTopup = \App\Models\Topup::where('user_id', $user->id)->latest('id')->first();
        if ($lastTopup && $lastTopup->created_at->gt(now()->subMinutes($cooldown))) {
            return back()->with('warning', "Vui lòng chờ {$cooldown} phút trước khi nạp tiếp.")->withInput();
        }

        $ref = 'TP' . now()->format('ymdHis') . Str::upper(Str::random(6));
        \App\Models\Topup::create([
            'user_id'       => $user->id,
            'amount_vnd'    => $amount,
            'coins'         => $amount,
            'status'        => 'pending',
            'reference'     => $ref,
            'transfer_note' => "S{$user->id}",
        ]);

        return back()->with('success', 'Đã ghi nhận yêu cầu nạp. Sau khi chuyển khoản đúng nội dung, xu sẽ được cộng trong ~10 phút.');
    }


    public function history(Request $request)
    {
        $user = $request->user();

        $topups = Topup::where('user_id', $user->id)
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('upgrade-history', compact('user', 'topups'));
    }
}
