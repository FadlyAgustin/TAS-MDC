<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Coba login admin dulu
        if (Auth::guard('admin')->attempt($request->only('email', 'password'))) {
            $admin = Auth::guard('admin')->user();

            if ($admin->role === 'warehouse') {
                return redirect()->route('warehouse.dashboard.index');
            } elseif ($admin->role === 'finance') {
                return redirect()->route('finance.dashboard.index');
            }
        }

        // Coba login tenant
        if (Auth::guard('tenant')->attempt($request->only('email', 'password'))) {
            return redirect()->route('tenant.dashboard.index');
        }

        return back()->withErrors(['email' => 'Email atau password salah']);
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        Auth::guard('tenant')->logout();
        return redirect()->route('login');
    }
}
