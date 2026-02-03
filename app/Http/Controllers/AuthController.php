<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
   
    public function showLoginForm() {
        return view('auth.login');
    }

 
    public function login(Request $request) {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            return redirect()->intended('/home');
        }

        return back()->withErrors(['email' => 'بيانات الدخول غير صحيحة']);
    }

    public function showRegisterForm() {
        return view('auth.register');
    }
public function register(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|confirmed|min:6',
        'phone' => 'required|string|max:20',
        'national_id' => 'required|string|max:20',
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'national_id' => $request->national_id,
        'password' => bcrypt($request->password),
        'diseases' => $request->diseases,   

        'other_diseases' => $request->other_diseases,
        'previous_test' => $request->previous_test ?? 'no',
    ]);

    Auth::login($user);

    return redirect('/home');
}

}
