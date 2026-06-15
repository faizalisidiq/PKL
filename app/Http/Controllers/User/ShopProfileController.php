<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Rombong;
use Illuminate\Support\Facades\Auth;

class ShopProfileController extends Controller
{
    /**
     * Tampilkan profile toko dari landing page
     */
    public function show($rombongId)
    {
        // Ambil data rombong dengan relasi user dan produk
        $rombong = Rombong::with(['user', 'produk', 'lapak', 'lapakAsli'])
            ->findOrFail($rombongId);

        // Pastikan rombong aktif/terdaftar
        if (!$rombong->user || !in_array($rombong->user->status ?? '', ['approve', 'disetujui'])) {
            abort(404, 'Toko tidak ditemukan atau tidak aktif');
        }

        // Ambil produk toko
        $produk = $rombong->produk()
            ->select('produk_id', 'nama_produk', 'harga', 'foto_produk', 'deskripsi')
            ->orderBy('created_at', 'desc')
            ->get();

        // Hitung statistik
        $totalProduk = $produk->count();

        // Cek apakah pembeli sudah login
        $isPembeliLoggedIn = Auth::check()
            && Auth::user()
            && Auth::user()->role === 'pembeli'
            && Auth::user()->status === 'approve';

        $currentPembeliId = $isPembeliLoggedIn ? Auth::id() : null;

        return view('user.shop-profile', [
            'rombong' => $rombong,
            'produk' => $produk,
            'totalProduk' => $totalProduk,
            'lapakInfo' => $rombong->lapak,
            'lapakAsliInfo' => $rombong->lapakAsli,
            'isPembeliLoggedIn' => $isPembeliLoggedIn,
            'currentPembeliId' => $currentPembeliId,
        ]);
    }
}
