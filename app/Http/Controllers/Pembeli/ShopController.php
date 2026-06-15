<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Rombong;
use App\Models\Produk;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * 📋 HALAMAN DAFTAR PRODUK (Katalog)
     * 
     * Fitur:
     * - Tampilkan produk dari pedagang yang BUKA hari ini
     * - Filter berdasarkan kategori
     * - Search berdasarkan nama produk
     * - Pagination 12 produk per halaman
     * 
     * Query Parameters:
     * - ?kategori=makanan → Filter kategori
     * - ?search=nasi → Cari produk dengan nama "nasi"
     */
    public function index(Request $request)
    {
        $today = now();
        if ($today->hour < 8 || ($today->hour == 8 && $today->minute < 29)) {
            $today = $today->copy()->subDay();
        }

        // 1️⃣ MULAI QUERY - Ambil produk available dari semua pedagang
        $query = Produk::with([
                    'user.rombong',
                    'lapak',
                    'user.kehadiran' => function ($attendanceQuery) use ($today) {
                        $attendanceQuery->whereDate('tanggal', $today->toDateString())
                            ->latest('waktu_konfirmasi');
                    },
                ])
                    ->available();

        // 2️⃣ FILTER KATEGORI (jika ada)
        // Contoh: /shop?kategori=makanan
        if ($request->filled('kategori')) {
            $query->kategori($request->kategori); // Scope: where kategori = ?
        }

        // 2b️⃣ FILTER TOKO (jika ada)
        // Contoh: /shop?toko=Kopi Subuh Bang Dedi
        if ($request->filled('toko')) {
            $query->whereHas('user.rombong', function ($rombongQuery) use ($request) {
                $rombongQuery->where('nama_jualan', $request->toko);
            });
        }

        // 3️⃣ SEARCH PRODUK & NAMA TOKO (jika ada)
        // Contoh: /shop?search=nasi goreng
        // Cari di: nama produk, nama toko (rombong), nama user (pedagang)
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('nama_produk', 'like', "%{$searchTerm}%")
                  ->orWhereHas('user.rombong', function ($rombongQuery) use ($searchTerm) {
                      $rombongQuery->where('nama_jualan', 'like', "%{$searchTerm}%");
                  })
                  ->orWhereHas('user', function ($userQuery) use ($searchTerm) {
                      $userQuery->where('nama', 'like', "%{$searchTerm}%");
                  });
            });
        }

        // 4️⃣ SORTING - Urutkan produk terbaru
        $query->latest(); // ORDER BY created_at DESC

        // 5️⃣ PAGINATION - 12 produk per halaman
        $produks = $query->paginate(12);

        // 6️⃣ DATA TAMBAHAN untuk View
        $kategoris = ['makanan', 'minuman', 'snack', 'lainnya'];
        $namaTokos = Rombong::query()
            ->whereHas('produk', function ($produkQuery) {
                $produkQuery->available();
            })
            ->whereNotNull('nama_jualan')
            ->orderBy('nama_jualan')
            ->pluck('nama_jualan');
        $selectedKategori = $request->kategori;
        $selectedToko = $request->toko;
        $searchTerm = $request->search;

        // 7️⃣ KIRIM KE VIEW
        return view('pembeli.shop.index', compact(
            'produks',         // Data produk (dengan pagination)
            'kategoris',       // Array kategori untuk filter
            'namaTokos',       // Daftar nama toko
            'selectedKategori', // Kategori yang sedang dipilih
            'selectedToko',    // Toko yang sedang dipilih
            'searchTerm'       // Kata kunci search
        ));
    }

    /**
     * 🔍 HALAMAN DETAIL PRODUK
     * 
     * Parameter:
     * - $slug → URL-friendly nama produk (contoh: nasi-goreng-spesial)
     * 
     * Fitur:
    * - Tampilkan detail lengkap produk
     * - Info pedagang & lapak
     * - Cek apakah produk bisa dibeli (pedagang buka, stok ada)
     * - Button "Tambah ke Keranjang"
     */
    public function show($slug)
    {
        $today = now();
        if ($today->hour < 8 || ($today->hour == 8 && $today->minute < 29)) {
            $today = $today->copy()->subDay();
        }

        // 1️⃣ CARI PRODUK BERDASARKAN SLUG
        // findBySlug() adalah custom method di Model Produk
        $produk = Produk::with([
                    'user.rombong',
                    'lapak',
                    'user.kehadiran' => function ($attendanceQuery) use ($today) {
                        $attendanceQuery->whereDate('tanggal', $today->toDateString())
                            ->latest('waktu_konfirmasi');
                    },
                ])
                    ->where('slug', $slug)
                    ->firstOrFail(); // 404 jika tidak ketemu

        // 2️⃣ CEK STATUS PRODUK
        $isPedagangBuka = $produk->isPedagangBuka(); // Cek pedagang buka hari ini
        $isInStock = $produk->is_in_stock;           // Cek stok > 0
        $canOrder = $produk->is_available && $isPedagangBuka && $isInStock;

        // 3️⃣ PRODUK SEJENIS (Rekomendasi)
        // Ambil 4 produk lain dari kategori yang sama
        $relatedProducts = Produk::with([
                                'user.rombong',
                                'lapak',
                                'user.kehadiran' => function ($attendanceQuery) use ($today) {
                                    $attendanceQuery->whereDate('tanggal', $today->toDateString())
                                        ->latest('waktu_konfirmasi');
                                },
                            ])
                            ->available()
                            ->where('kategori', $produk->kategori)
                            ->where('produk_id', '!=', $produk->produk_id) // Kecuali produk ini
                            ->inRandomOrder() // Acak
                            ->limit(4)
                            ->get();

        // 4️⃣ KIRIM KE VIEW
        return view('pembeli.shop.show', compact(
            'produk',           // Data produk lengkap
            'isPedagangBuka',   // Boolean: pedagang buka?
            'canOrder',         // Boolean: bisa pesan?
            'relatedProducts'   // Produk rekomendasi
        ));
    }
}

