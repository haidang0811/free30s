<x-home-layout>
<div class="form-box">

    <div class="text-center" style="margin: 12px">
        <!-- Tiêu đề -->
        <h2 class="mb-3" style="font-size: 24px;">
        HỒ SƠ KHÁCH HÀNG          
        </h2>
    </div>
    


    <div class="form-box justify-center">
        <div class="w-full max-w-md">
            
            <!-- Thông tin hồ sơ -->
            <div class="bg-white  shadow rounded-xl p-6 mb-6">
                @include('profile.partials.update-profile-information-form')
            </div>

            <!-- Đổi mật khẩu -->
            <div class="bg-white  shadow rounded-xl p-6">
                @include('profile.partials.update-password-form')
            </div>

            <!-- Nếu cần phần xóa tài khoản -->
            <!--
            <div class="bg-white dark:bg-gray-800 shadow rounded-xl p-6 mt-6">
                @include('profile.partials.delete-user-form')
            </div>
            -->
        </div>
    </div>
    </div>
</x-home-layout>
