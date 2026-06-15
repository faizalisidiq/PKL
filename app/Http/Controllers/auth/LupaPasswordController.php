<?php

namespace App\Http\Controllers\auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;

class LupaPasswordController extends Controller
{
    /**
     * Tampilkan form reset password
     */
    public function directResetForm()
    {
        return view('auth.reset-password');
    }

    /**
     * Proses reset password menggunakan nomor telepon
     */
    public function directResetPassword(Request $request)
    {
        // ✅ Validasi menggunakan no_telp
        $request->validate([
            'no_telp' => 'required|string|exists:users,no_telp',
            'password' => [
                'required',
                'string',
                'min:6',
                'confirmed'
            ],
        ], [
            'no_telp.required' => 'Nomor telepon wajib diisi.',
            'no_telp.exists' => 'Nomor telepon tidak ditemukan dalam sistem.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        try {
            // ✅ Cari user berdasarkan nomor telepon
            $user = User::where('no_telp', $request->no_telp)->first();
            
            if (!$user) {
                return back()->withErrors(['no_telp' => 'Nomor telepon tidak ditemukan dalam sistem.']);
            }

            // Update password
            $user->forceFill([
                'password' => Hash::make($request->password),
            ])->setRememberToken(Str::random(60));

            $user->save();

            // Fire the password reset event
            event(new PasswordReset($user));

            // Redirect to login with success message
            return redirect()->route('user.login')
                ->with('success', 'Password berhasil diperbarui! Silakan login dengan password baru Anda.');

        } catch (\Exception $e) {
            return back()
                ->withErrors(['general' => 'Terjadi kesalahan saat mereset password. Silakan coba lagi.'])
                ->withInput();
        }
    }
}