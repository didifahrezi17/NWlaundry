<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SuperAdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $admin = Auth::guard('admin')->user();

        if (!$admin) {
            return redirect()->route('admin.login');
        }

        if ($admin->isOutletAdmin()) {
            return redirect()->route('admin.orders.index')->with('error', 'Akses dibatasi. Akun Admin Outlet hanya dapat mengakses halaman pesanan cabang.');
        }

        return $next($request);
    }
}
