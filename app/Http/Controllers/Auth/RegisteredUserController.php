<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate(
            // RULES
            [
                'name'          => ['required', 'string', 'max:255'],
                'email'         => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
                'phone_number'  => ['nullable', 'string', 'max:20'],
                'password'      => ['required', 'confirmed', Rules\Password::defaults()],
            ],
            // MESSAGES (Việt hóa)
            [
                'name.required'         => 'Vui lòng nhập họ & tên.',
                'email.required'        => 'Vui lòng nhập email.',
                'email.email'           => 'Email không hợp lệ.',
                'email.unique'          => 'Email này đã tồn tại, vui lòng dùng email khác.',
                'password.required'     => 'Vui lòng nhập mật khẩu.',
                'password.confirmed'    => 'Xác nhận mật khẩu không khớp.',
                'password.min'          => 'Mật khẩu phải có ít nhất :min ký tự.',
                'password.max'          => 'Nhập mật khẩu quá dài',
                'phone_number.max'      => 'Số điện thoại tối đa :max ký tự.',
            ],
            // ATTRIBUTES (đổi tên trường trong message)
            [
                'name'                  => 'họ & tên',
                'email'                 => 'email',
                'password'              => 'mật khẩu',
                'password_confirmation' => 'xác nhận mật khẩu',
                'phone_number'          => 'số điện thoại',
            ]
        );

        $user = User::create([
            'name'         => $request->name,
            'email'        => $request->email,
            'phone_number' => $request->phone_number,
            'password'     => Hash::make($request->password),
        ]);

        event(new Registered($user));
        Auth::login($user);

        return redirect(RouteServiceProvider::HOME);
    }
}
