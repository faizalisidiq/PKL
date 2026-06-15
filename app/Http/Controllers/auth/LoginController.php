<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function authenticateUser(Request $request)
    {
        // ✅ Validasi menggunakan no_telp
        $credentials = $request->validate([
            'no_telp'  => 'required|string',
            'password' => 'required',
        ], [
            'no_telp.required' => 'Nomor telepon wajib diisi',
            'password.required' => 'Password wajib diisi',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Cek status approval
            if ($user->status !== 'approve') {
                Auth::logout();
                return back()->withErrors([
                    'no_telp' => 'Akun Anda belum disetujui admin.',
                ]);
            }

            // Cek role bukan admin
            if ($user->role === 'admin') {
                Auth::logout();
                return back()->withErrors([
                    'no_telp' => 'Silakan login melalui halaman admin.',
                ]);
            }

            $request->session()->regenerate();
            
            // 🔥 Flash untuk popup
            session()->flash('show_popup', true);

            return redirect('/user/dashboard#anggota-lapak');
            }
    
            return back()->withErrors([
                'no_telp' => 'Nomor telepon atau password salah.',
            ]);
        }

    public function authenticateAdmin(Request $request)
    {
        // ✅ Validasi menggunakan no_telp
        $credentials = $request->validate([
            'no_telp'  => 'required|string',
            'password' => 'required',
        ], [
            'no_telp.required' => 'Nomor telepon wajib diisi',
            'password.required' => 'Password wajib diisi',
        ]);

        // Cek kredensial dengan database
        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Cek role admin
            if ($user->role !== 'admin') {
                Auth::logout();
                return back()->withErrors([
                    'no_telp' => 'Akun ini bukan akun admin.',
                ]);
            }

            // Generate session
            $request->session()->regenerate();
            
            return redirect()->intended('/admin/dashboard#anggota-lapak');
        }

        // Jika kredensial salah
        return back()->withErrors([
            'no_telp' => 'Nomor telepon atau password salah.',
        ]);
    }

    public function logout(Request $request){
        $redirect = 'login';

        if (auth()->check()){
            $user = auth()->user();

            if($user->role== 'admin'){
                $redirect = 'admin.login';
            }else{
                $redirect = 'user.login';
            }
        }

        auth()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();


        return redirect()->route($redirect);
    }

    public function authenticatePembeli(Request $request)
    {
        // Validasi menggunakan email
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password wajib diisi',
        ]);

        // Cek kredensial dengan database
        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Cek role pembeli
            if ($user->role !== 'pembeli') {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akun ini bukan akun pembeli. Silakan gunakan akun yang sesuai.',
                ]);
            }

            // Cek status approval (meski pembeli langsung approve, tetap validasi)
            if ($user->status !== 'approve') {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akun Anda belum aktif. Silakan hubungi admin.',
                ]);
            }

            // Generate session
            $request->session()->regenerate();
            
            // Redirect ke halaman shop pembeli
            return redirect()->route('shop.index')
                ->with('success', 'Selamat datang, ' . $user->name . '! 🛒');
        }

        // Jika kredensial salah
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput($request->only('email'));
    }
}
