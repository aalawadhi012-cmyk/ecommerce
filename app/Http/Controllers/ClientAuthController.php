<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientAuthController extends Controller
{
    // عرض صفحة تسجيل الدخول
    public function showLoginForm()
    {
        return view('client.login'); // أنشئ ملف Blade login للعميل
    }

    // تسجيل دخول العميل
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if(Auth::guard('client')->attempt($credentials)) {
            return redirect('/'); // بعد تسجيل الدخول
        }

        return back()->withErrors(['email' => 'بيانات الدخول غير صحيحة']);
    }

    // تسجيل خروج العميل
    public function logout(Request $request)
    {
        Auth::guard('client')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/'); // بعد الخروج
    }
}
