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
    'role' => ['required', 'in:user,employee,admin'],
]);

$user = User::create([
    'name' => $request->name,
    'email' => $request->email,
    'mobile' => $request->mobile,
    'password' => Hash::make($request->password),
    'role' => $request->role,
    'is_active' => true,
]);

        Auth::login($user);

        return redirect('/');
    }
}
