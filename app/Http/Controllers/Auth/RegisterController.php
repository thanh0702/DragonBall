<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
$request->validate([
    'name' => ['required', 'string', 'max:30'],
    'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
    'mobile' => ['required', 'string', 'max:12', 'regex:/^\d+$/', 'unique:users,mobile'],
    'password' => ['required', 'confirmed', Rules\Password::defaults()],
], [
    'email.unique' => 'Email này đã được đăng ký. Vui lòng sử dụng email khác.',
    'mobile.unique' => 'Số điện thoại này đã được đăng ký. Vui lòng sử dụng số điện thoại khác.',
    'name.required' => 'Vui lòng nhập tên.',
    'name.max' => 'Tên không được vượt quá 30 ký tự.',
    'email.required' => 'Vui lòng nhập email.',
    'email.email' => 'Email không hợp lệ.',
    'mobile.required' => 'Vui lòng nhập số điện thoại.',
    'mobile.regex' => 'Số điện thoại chỉ được chứa chữ số.',
    'mobile.max' => 'Số điện thoại không được vượt quá 12 chữ số.',
    'password.required' => 'Vui lòng nhập mật khẩu.',
    'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
]);

$user = User::create([
    'name' => $request->name,
    'email' => $request->email,
    'mobile' => $request->mobile,
    'password' => Hash::make($request->password),
    'role' => 'user',
    'is_active' => true,
]);

        Auth::login($user);

        return redirect('/');
    }
}
