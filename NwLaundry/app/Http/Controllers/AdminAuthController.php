<?php

namespace App\Http\Controllers;

use App\Models\BusinessProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::guard('admin')->check()) {
            $admin = Auth::guard('admin')->user();
            if ($admin->isOutletAdmin()) {
                return redirect()->route('admin.orders.index');
            }
            return redirect()->route('admin.dashboard');
        }

        $profile = BusinessProfile::first();
        return view('admin.auth.login', compact('profile'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::guard('admin')->attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $admin = Auth::guard('admin')->user();

            if ($admin->isOutletAdmin()) {
                return redirect()->route('admin.orders.index')->with('success', "Selamat datang, {$admin->name}! Panel pesanan cabang siap digunakan.");
            }

            return redirect()->intended(route('admin.dashboard'))->with('success', 'Selamat datang di Panel Administrasi NW Express Laundry!');
        }

        return back()->withInput($request->only('username'))->withErrors([
            'username' => 'Kombinasi username atau password tidak valid.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Anda telah berhasil logout.');
    }
}
