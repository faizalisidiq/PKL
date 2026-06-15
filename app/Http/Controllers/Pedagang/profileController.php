<?php

namespace App\Http\Controllers\Pedagang;

use App\Http\Controllers\Controller;
use App\Models\Rombong;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();

        if ($user && $user->role === 'pembeli') {
            return redirect()->route('pembeli.profile.edit');
        }

        $rombong = $user?->rombong ?? new Rombong();

        return view('user.profile', compact('user', 'rombong'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $hasProfileImageColumn = Schema::hasColumn('users', 'profile_image');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:users,email,' . $user->user_id . ',user_id',
            'no_telp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:500',
            'nama_jualan' => 'nullable|string|max:255',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'foto_tetangga_kanan' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'foto_tetangga_kiri' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'foto_rombong' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if (array_key_exists('email', $validated) && $validated['email'] === '') {
            $validated['email'] = null;
        }

        if (array_key_exists('nama_jualan', $validated) && $validated['nama_jualan'] === '') {
            $validated['nama_jualan'] = null;
        }

        DB::beginTransaction();

        try {
            if ($hasProfileImageColumn && $request->hasFile('profile_image')) {
                if ($user->profile_image) {
                    Storage::disk('public')->delete($user->profile_image);
                }
                $validated['profile_image'] = $request->file('profile_image')->store('profile_images', 'public');
            }

            $rombong = $user->rombong ?? new Rombong();
            if (!$rombong->exists) {
                $rombong->user_id = $user->user_id;
            }

            if (array_key_exists('nama_jualan', $validated)) {
                $rombong->nama_jualan = $validated['nama_jualan'];
            }

            if ($request->hasFile('foto_rombong')) {
                if (!empty($rombong->foto_rombong)) {
                    Storage::disk('public')->delete($rombong->foto_rombong);
                }
                $rombong->foto_rombong = $request->file('foto_rombong')->store('foto_rombong', 'public');
            }

            if ($request->hasFile('foto_tetangga_kanan')) {
                if (!empty($rombong->foto_tetangga_kanan)) {
                    Storage::disk('public')->delete($rombong->foto_tetangga_kanan);
                }
                $rombong->foto_tetangga_kanan = $request->file('foto_tetangga_kanan')->store('foto_rombong', 'public');
            }

            if ($request->hasFile('foto_tetangga_kiri')) {
                if (!empty($rombong->foto_tetangga_kiri)) {
                    Storage::disk('public')->delete($rombong->foto_tetangga_kiri);
                }
                $rombong->foto_tetangga_kiri = $request->file('foto_tetangga_kiri')->store('foto_rombong', 'public');
            }

            $userData = [
                'name' => $validated['name'],
                'email' => $validated['email'] ?? null,
                'no_telp' => $validated['no_telp'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
            ];

            if ($hasProfileImageColumn) {
                $userData['profile_image'] = $validated['profile_image'] ?? $user->profile_image;
            }

            $user->update($userData);

            if ($rombong->exists || !empty($rombong->nama_jualan) || !empty($rombong->foto_rombong) || !empty($rombong->foto_tetangga_kanan) || !empty($rombong->foto_tetangga_kiri)) {
                $rombong->save();
            }

            DB::commit();

            return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
        } catch (\Throwable $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    public function deleteProfileImage()
    {
        $user = Auth::user();

        if (!Schema::hasColumn('users', 'profile_image')) {
            return response()->json(['success' => true, 'message' => 'Foto profil belum aktif di database']);
        }

        if ($user->profile_image) {
            Storage::disk('public')->delete($user->profile_image);
            $user->update(['profile_image' => null]);
        }

        return response()->json(['success' => true, 'message' => 'Foto profil berhasil dihapus']);
    }

    public function deleteNeighborImage(Request $request)
    {
        $user = Auth::user();
        $side = $request->input('side');
        $rombong = $user->rombong;

        if (!$rombong) {
            return response()->json(['success' => true, 'message' => 'Tidak ada data rombong']);
        }

        if ($side === 'kanan' && $rombong->foto_tetangga_kanan) {
            Storage::disk('public')->delete($rombong->foto_tetangga_kanan);
            $rombong->update(['foto_tetangga_kanan' => null]);
        } elseif ($side === 'kiri' && $rombong->foto_tetangga_kiri) {
            Storage::disk('public')->delete($rombong->foto_tetangga_kiri);
            $rombong->update(['foto_tetangga_kiri' => null]);
        }

        return response()->json(['success' => true, 'message' => 'Foto tetangga berhasil dihapus']);
    }

    public function getLocation()
    {
        $user = Auth::user();

        return response()->json([
            'latitude' => $user->latitude,
            'longitude' => $user->longitude,
        ]);
    }

    public function updateLocation(Request $request)
    {
        $validated = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $user = Auth::user();
        $user->update($validated);

        return response()->json(['success' => true, 'message' => 'Lokasi berhasil diperbarui']);
    }

    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ], [
            'current_password.required' => 'Password lama wajib diisi',
            'new_password.required' => 'Password baru wajib diisi',
            'new_password.min' => 'Password baru minimal 8 karakter',
            'new_password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        $user = Auth::user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai']);
        }

        $user->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        return redirect()->back()->with('success', 'Password berhasil diubah!');
    }
}
