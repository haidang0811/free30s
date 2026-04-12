<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    public function redirect(string $provider)
    {
        // Google/Facebook – yêu cầu scope cơ bản
        $scopes = $provider === 'google'
            ? ['email', 'profile']
            : ['public_profile', 'email'];

        return Socialite::driver($provider)->scopes($scopes)->redirect();
    }

    public function callback(string $provider)
    {
        
        try {
            // Lấy thông tin user từ provider (giữ session state mặc định)
            $oauthUser = Socialite::driver($provider)->user();

            $providerId = $oauthUser->getId();
            $email      = $oauthUser->getEmail();
            $name       = $oauthUser->getName() ?: $oauthUser->getNickname() ?: ('User '.Str::random(6));
            $avatarUrl  = $oauthUser->getAvatar();

            // 1) Ưu tiên tìm theo provider+provider_id (đã liên kết trước đó)
            $user = User::where('provider', $provider)
                        ->where('provider_id', $providerId)
                        ->first();

            // 2) Nếu chưa có, thử match theo email để liên kết tài khoản cũ
            if (!$user && $email) {
                $user = User::where('email', $email)->first();
                if ($user) {
                    $user->update([
                        'provider'    => $provider,
                        'provider_id' => $providerId,
                        'avatar'      => $avatarUrl ?: $user->avatar, // giữ avatar cũ nếu null
                    ]);
                }
            }

            // 3) Nếu vẫn chưa có → tạo mới
            if (!$user) {
                $user = User::create([
                    'name'        => $name,
                    'email'       => $email ?: (Str::uuid().'@no-email.local'),
                    'password'    => bcrypt(Str::random(16)),
                    'avatar'      => $avatarUrl ?: 'users/default.png',
                    'provider'    => $provider,
                    'provider_id' => $providerId,
                    // giữ nguyên coin=0, type, role_id… theo default của DB
                ]);
            }

            Auth::login($user, remember: true);

            return redirect()->intended('/'); // trang muốn về sau login
        } catch (\Throwable $e) {
            report($e);
            return redirect()->route('login')
                ->withErrors(['oauth' => 'Đăng nhập '.$provider.' thất bại: '.$e->getMessage()]);
        }
    }
}
