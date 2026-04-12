<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use App\Models\TiktokOrder;
use Illuminate\Support\Facades\Auth;


class HomeController extends Controller
{

    private $recaptchaSecret;

    public function __construct()
    {
        $this->recaptchaSecret = config('services.recaptcha.secret');
    }

    public function index()
    {
        $currentType = auth()->check() ? (auth()->user()->type ?? 'default') : 'default';
        $currentConfig = config('user_types.' . $currentType, config('user_types.default'));
        $tiers = collect([
            'default' => config('user_types.default'),
            2 => config('user_types.2'),
            3 => config('user_types.3'),
            4 => config('user_types.4'),
            5 => config('user_types.5'),
        ])->map(function ($cfg, $key) {
            $cfg['key'] = $key;
            return $cfg;
        });

        return view('page', compact('currentConfig', 'tiers'));
    }

    public function submit(Request $request)
    {
       //return $request->all(); die;
        // 1) Lấy config theo user_type hiện tại
        $currentType = Auth::check() ? (Auth::user()->type ?? 'default') : 'default';
        $currentConfig = config('user_types.' . $currentType, config('user_types.default'));

        // 2) Validate động theo captcha
        $rules = [
            'tiktok_url' => 'required|url',
            'country'    => 'nullable|string',
        ];
        if (!empty($currentConfig['captcha'])) {
            $rules['g-recaptcha-response'] = 'required';
        }

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => $validator->errors()->first(),
            ]);
        }

        $link = trim($request->input('tiktok_url'));
        $recaptchaResponse = $request->input('g-recaptcha-response');

        // 3) Validate định dạng TikTok link
        if (!$this->isValidTiktokLink($link)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Invalid TikTok link format.',
            ]);
        }

        // 4) Verify reCAPTCHA nếu tier yêu cầu
        if (!empty($currentConfig['captcha'])) {
            if (!$this->verifyRecaptcha($recaptchaResponse)) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'reCAPTCHA verification failed.',
                ]);
            }
        }

        // 5) Tính quantity theo config (KHÔNG tin dữ liệu client)
        $quantity = (int) ($currentConfig['views'] ?? 1);

        // 6) Gọi API smmcost
        $apiResponse = $this->callSmmcostApi($link,$quantity);
        $result = json_decode($apiResponse, true);

        if (isset($result['order'])) {
            TiktokOrder::create([
                'user_id'  => Auth::check() ? Auth::id() : null,
                'link'     => $link,
                'country'  => $request->input('country'),
                'order_id' => $result['order'],
                'quantity' => $quantity, // theo tier
                // 'wait'   => (int)($currentConfig['wait'] ?? 0), // nếu muốn log thêm
                // 'user_type' => $currentType,                   // nếu muốn log theo tier
            ]);

            return response()->json([
                'status'  => 'success',
                'message' => 'Link TikTok đã được tăng view thành công!.',
                // 'order_id' => $result['order']
            ]);
        }

        return response()->json([
            'status'  => 'error',
            'message' => 'Lỗi hệ thống vui lòng thử lại sau!.',
        ]);
    }


    private function isValidTiktokLink($link)
    {
        return preg_match('/^https?:\/\/([a-z]+\.)?tiktok\.com\/.+$/', $link);
    }

    private function verifyRecaptcha($response)
    {
        // 👉 Nếu bạn đang test và muốn tắt captcha thì return true luôn
        // return true;

        $verifyUrl = "https://www.google.com/recaptcha/api/siteverify";
        $response = Http::asForm()->post($verifyUrl, [
            'secret' => $this->recaptchaSecret,
            'response' => $response
        ]);

        return $response->json()['success'] ?? false;
    }

    private function callSmmcostApi($link, $view)
    {
        $postData = [
            'key' => 'dda8a4f313b91254f589ddc57dc15dce',
            'action' => 'add',
            'service' => '10320',
            'link' => $link,
            'quantity' => $view
        ];

        $response = Http::asForm()->post('https://smmcost.com/api/v2', $postData);

        return $response->body();
    }
}
