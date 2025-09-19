<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CustomerAuthController extends Controller
{
    // عرض صفحة التسجيل
    public function showRegister()
    {
        return view('customers.auth.register');
    }

    // تخزين بيانات التسجيل
    public function register(Request $request)
    {
        $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:customers',
            'password'              => 'required|min:6|confirmed',
        ]);

        $customer = Customer::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::guard('customer')->login($customer);

        // التحقق إذا فيه منتج تم محاولة إضافته قبل التسجيل
        $nextProductId = session('next_product_id');
        if ($nextProductId) {
            session()->forget('next_product_id');
            return redirect()->route('cart.add', $nextProductId);
        }

        return redirect()->route('cart.index');
    }

    // عرض صفحة تسجيل الدخول
    public function showLogin()
    {
        return view('customers.auth.login');
    }

    // تنفيذ تسجيل الدخول
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ]);

        if (Auth::guard('customer')->attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();

            // التحقق إذا فيه منتج تم محاولة إضافته قبل الدخول
            $nextProductId = session('next_product_id');
if ($nextProductId) {
    session()->forget('next_product_id');
    return redirect()->route('cart.add', $nextProductId);
}

return redirect()->route('cart.index');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials',
        ]);
    }

    // تسجيل الخروج
    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('customer.login');
    }
}
