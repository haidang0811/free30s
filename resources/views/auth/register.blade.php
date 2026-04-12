<x-home-layout>
<div class="form-box">


    <div class="text-center" style="margin: 12px">
        <!-- Tiêu đề -->
        <h2 class="mb-3 tiktok-text-shadow" style="font-size: 24px;">
        ĐĂNG KÝ NGAY ĐỂ MỞ KHOÁ TRẢI NGHIỆM TĂNG CƯỜNG!            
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

    <div class="text-center mb-4">
        <span>Bạn đã có tài khoản?</span>
        <a href="{{ route('login') }}" class="text-blue-600 font-semibold">Đăng nhập ngay</a>
    </div>
    
            {{-- Google Button --}}
        <a href="{{ route('social.redirect', 'google') }}"
            class="btn text-white fw-semibold w-100 mb-2 d-flex align-items-center justify-content-center login-google">
            Đăng nhập với Google
        </a>

 

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Họ & Tên -->
        <div>
            <x-input-label for="name" :value="__('Họ & Tên')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email (dùng để đăng nhập)')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Số điện thoại -->
        <div class="mt-4">
            <x-input-label for="phone_number" :value="__('Số điện thoại')" />
            <x-text-input id="phone_number" class="block mt-1 w-full" type="text" name="phone_number" :value="old('phone_number')" autofocus autocomplete="tel" />
            <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
        </div>

        <!-- Mật khẩu -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Mật khẩu')" />
            <x-text-input id="password" class="block mt-1 w-full"
                          type="password"
                          name="password"
                          required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Nhập lại mật khẩu -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Nhập lại mật khẩu')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                          type="password"
                          name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <button id="submit-btn" class="btn btn-primary w-100">
                <i class="bi bi-send-fill me-2"></i>ĐĂNG KÝ
            </button>
        </div>
    </form>
    </div>
    </div>
    </div>
</x-home-layout>
