<x-home-layout>
<div class="form-box">


    <div class="text-center" style="margin: 12px">
        <!-- Tiêu đề -->
        <h2 class="mb-3 tiktok-text-shadow" style="font-size: 24px;">
        ĐĂNG NHẬP NGAY ĐỂ MỞ KHOÁ TRẢI NGHIỆM TĂNG CƯỜNG!            
        </h2>
        <!-- CTA -->
        <div>
            <h4 class="text-danger mb-0 text-center">
                NHẬN NGAY 200 VIEWS TRONG VÀI CÚ CLICK
            </h4>
        </div>
    </div>
    
    <div class="card border-0 shadow-sm mb-4 feature-box">
    <div class="card-body p-3 p-md-4">
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    {{-- Thông báo lỗi OAuth (nếu có) --}}
    @if ($errors->has('oauth'))
    <div class="mb-4 text-sm text-red-600 dark:text-red-400">
        {{ $errors->first('oauth') }}
    </div>
    @endif

    <div class="text-center mb-4">
        <span>Bạn chưa có tài khoản?</span>
        <a href="{{ route('register') }}" class="text-blue-600 font-semibold">Đăng ký ngay</a>
    </div>

   
        {{-- Google Button --}}
        <a href="{{ route('social.redirect', 'google') }}"
            class="btn text-white fw-semibold w-100 mb-2 d-flex align-items-center justify-content-center login-google">
            Đăng nhập với Google
        </a>

    
 

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Nhập email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Mật khẩu')" />
            <x-text-input id="password" class="block mt-1 w-full"
                type="password"
                name="password"
                required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <x-checkbox-input id="remember_me" name="remember" :checked="old('remember')" />
                <x-input-label style="padding-left: 5px;" for="password" :value="__('Ghi nhớ')" />
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            <button id="submit-btn" class="btn btn-primary w-100">
                <i class="bi bi-send-fill me-2"></i>ĐĂNG NHẬP
            </button>
        </div>
    </form>
    </div>
    </div>
    </div>
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "url": "https://free30s.com/login",
  "name": "Đăng nhập Free30s",
  "description": "Đăng nhập để sử dụng hệ thống tăng view TikTok miễn phí của Free30s.",
  "isPartOf": { "@id": "https://free30s.com/#website" },
  "inLanguage": "vi"
}
</script>

</x-home-layout>