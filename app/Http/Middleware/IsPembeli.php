<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsPembeli
{
    /**
     * Handle an incoming request.
     * 
     * Middleware ini memastikan hanya user dengan role 'pembeli' 
     * yang bisa mengakses routes cart, checkout, dan orders pembeli.
     * 
     * Flow:
     * 1. Cek apakah user sudah login
     * 2. Cek apakah role = 'pembeli'
     * 3. Jika bukan pembeli, redirect sesuai role-nya
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek 1: User harus sudah login
        if (!Auth::check()) {
            return redirect()->route('pembeli.login')
                ->with('error', 'Silakan login terlebih dahulu untuk mengakses keranjang belanja.');
        }

        $user = Auth::user();

        // Cek 2: Role harus 'pembeli'
        if ($user->role !== 'pembeli') {
            // Redirect sesuai role masing-masing
            switch ($user->role) {
                case 'admin':
                    return redirect()->route('admin.dashboard')
                        ->with('error', 'Halaman pembeli hanya untuk akun pembeli.');
                
                case 'user': // pedagang/user biasa
                    return redirect()->route('user.dashboard')
                        ->with('error', 'Halaman pembeli hanya untuk akun pembeli.');
                
                default:
                    // Role tidak dikenali
                    Auth::logout();
                    return redirect()->route('pembeli.login')
                        ->with('error', 'Akses ditolak. Role tidak valid.');
            }
        }

        // Cek 3: Status pembeli harus 'approve' (opsional, sesuai kebutuhan)
        // if ($user->status !== 'approve') {
        //     return redirect()->route('user.login')
        //         ->with('error', 'Akun Anda belum disetujui admin.');
        // }

        // ✅ Lolos semua validasi, lanjut ke controller
        return $next($request);
    }
}
