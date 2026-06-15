<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Tampilkan halaman keranjang belanja
     * 
     * Flow:
     * 1. Ambil semua cart items milik user yang login
     * 2. Eager load relasi (produk, produk.user/pedagang, produk.lapak)
     * 3. Group by pedagang untuk kemudahan checkout per pedagang
     * 4. Validasi setiap item (cek stok, cek pedagang buka)
     * 5. Hitung total per pedagang dan grand total
     */
    public function index()
    {
        $userId = Auth::id();

        // Ambil cart items dengan relasi lengkap
        $cartItems = Cart::with(['produk.user', 'produk.lapak'])
            ->where('user_id', $userId)
            ->get();

        // Group by pedagang untuk tampilan yang rapi
        $groupedCart = $cartItems->groupBy(function($item) {
            return $item->produk->user_id;
        });

        // Hitung total per pedagang dan validasi
        $cartData = [];
        $grandTotal = 0;
        $selectedTotal = 0;
        $hasInvalidItems = false;

        foreach ($groupedCart as $pedagangId => $items) {
            $pedagang = $items->first()->produk->user;
            $subtotal = 0;
            $selectedSubtotal = 0;
            $validItems = [];
            $invalidItems = [];

            foreach ($items as $item) {
                // Cek validitas item
                $isValid = $item->isValid();
                $itemSubtotal = $item->subtotal;

                if ($isValid) {
                    $validItems[] = $item;
                    $subtotal += $itemSubtotal;
                    
                    // Hitung hanya yang dipilih
                    if ($item->is_selected) {
                        $selectedSubtotal += $itemSubtotal;
                    }
                } else {
                    $invalidItems[] = $item;
                    $hasInvalidItems = true;
                }
            }

            $cartData[] = [
                'pedagang' => $pedagang,
                'valid_items' => $validItems,
                'invalid_items' => $invalidItems,
                'subtotal' => $subtotal,
                'selected_subtotal' => $selectedSubtotal,
                'lapak' => $items->first()->produk->lapak
            ];

            $grandTotal += $subtotal;
            $selectedTotal += $selectedSubtotal;
        }

        return view('pembeli.cart', compact('cartData', 'grandTotal', 'selectedTotal', 'hasInvalidItems'));
    }

    /**
     * Tambah produk ke keranjang
     * 
     * Request:
     * - produk_id (required)
     * - jumlah (required, min 1)
     * - catatan (optional)
     * 
     * Validate:
     * 1. Produk harus ada dan available
     * 2. Pedagang harus buka hari ini
     * 3. Stok harus mencukupi
     * 4. Jika sudah ada di cart, update jumlah
     */
    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,produk_id',
            'jumlah' => 'required|integer|min:1',
            'catatan' => 'nullable|string|max:500'
        ]);

        try {
            $produk = Produk::find($request->produk_id);

            if (!$produk) {
                return back()->with('error', 'Produk tidak ditemukan');
            }

            // Validasi 1: Produk available?
            if (!$produk->is_available) {
                return back()->with('error', 'Produk sedang tidak tersedia');
            }

            // Validasi 2: Pedagang buka?
            if (!$produk->isPedagangBuka()) {
                return back()->with('error', 'Pedagang sedang tidak buka hari ini');
            }

            // Validasi 3: Stok cukup?
            if (!$produk->cekStok($request->jumlah)) {
                return back()->with('error', "Stok tidak mencukupi. Stok tersedia: {$produk->stok}");
            }

            $userId = Auth::id();

            // Cek apakah produk sudah ada di cart
            $existingCart = Cart::where('user_id', $userId)
                ->where('produk_id', $request->produk_id)
                ->first();

            if ($existingCart) {
                // Update jumlah
                $newJumlah = $existingCart->jumlah + $request->jumlah;

                // Cek stok untuk jumlah baru
                if (!$produk->cekStok($newJumlah)) {
                    return back()->with('error', "Stok tidak mencukupi. Stok tersedia: {$produk->stok}");
                }

                $existingCart->updateJumlah($newJumlah);

                // Update catatan jika ada
                if ($request->filled('catatan')) {
                    $existingCart->catatan = $request->catatan;
                    $existingCart->save();
                }

                return back()->with('success', 'Jumlah produk di keranjang berhasil diperbarui');
            } else {
                // Tambah item baru
                Cart::create([
                    'user_id' => $userId,
                    'produk_id' => $request->produk_id,
                    'jumlah' => $request->jumlah,
                    'harga_satuan' => $produk->harga, // Snapshot harga saat ini
                    'catatan' => $request->catatan
                ]);

                return back()->with('success', 'Produk berhasil ditambahkan ke keranjang');
            }
        } catch (\Exception $e) {
            \Log::error('Cart store error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat menambahkan ke keranjang');
        }
    }

    /**
     * Update jumlah item di keranjang
     * 
     * Request:
     * - jumlah (required, min 1)
     * 
     * Validasi:
     * - Hanya owner cart yang bisa update
     * - Stok harus mencukupi
     * - Pedagang harus masih buka
     */
    public function update(Request $request, $cartId)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1'
        ]);

        $cart = Cart::findOrFail($cartId);

        // Pastikan cart milik user yang login
        if ($cart->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $produk = $cart->produk;

        // Validasi stok
        if (!$produk->cekStok($request->jumlah)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => "Stok tidak mencukupi. Stok tersedia: {$produk->stok}"
                ], 422);
            }

            return back()->with('error', "Stok tidak mencukupi. Stok tersedia: {$produk->stok}");
        }

        // Validasi pedagang masih buka
        if (!$produk->isPedagangBuka()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pedagang sudah tutup. Item akan dihapus dari keranjang.'
                ], 422);
            }

            return back()->with('error', 'Pedagang sudah tutup. Item akan dihapus dari keranjang.');
        }

        // Update jumlah dan harga (snapshot terbaru)
        $cart->updateJumlah($request->jumlah);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Jumlah berhasil diperbarui'
            ]);
        }

        return back()->with('success', 'Jumlah berhasil diperbarui');
    }

    /**
     * Hapus item dari keranjang
     */
    public function destroy($cartId)
    {
        $cart = Cart::findOrFail($cartId);

        // Pastikan cart milik user yang login
        if ($cart->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $cart->delete();

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Item berhasil dihapus dari keranjang'
            ]);
        }

        return back()->with('success', 'Item berhasil dihapus dari keranjang');
    }

    /**
     * Hapus semua item invalid dari keranjang
     * 
     * Invalid items:
     * - Produk sudah tidak available
     * - Pedagang tidak buka
     * - Stok tidak mencukupi
     * - Produk sudah dihapus
     */
    public function clearInvalid()
    {
        $userId = Auth::id();
        $cartItems = Cart::with('produk')->where('user_id', $userId)->get();

        $deletedCount = 0;

        foreach ($cartItems as $item) {
            if (!$item->isValid()) {
                $item->delete();
                $deletedCount++;
            }
        }

        if ($deletedCount > 0) {
            return back()->with('success', "{$deletedCount} item tidak valid berhasil dihapus");
        }

        return back()->with('info', 'Tidak ada item tidak valid di keranjang');
    }

    /**
     * Hapus semua item dari keranjang
     */
    public function clearAll()
    {
        $userId = Auth::id();
        $deletedCount = Cart::where('user_id', $userId)->delete();

        if ($deletedCount > 0) {
            return back()->with('success', 'Keranjang berhasil dikosongkan');
        }

        return back()->with('info', 'Keranjang sudah kosong');
    }

    /**
     * Update catatan item di keranjang
     */
    public function updateNote(Request $request, $cartId)
    {
        $request->validate([
            'catatan' => 'nullable|string|max:500'
        ]);

        $cart = Cart::findOrFail($cartId);

        // Pastikan cart milik user yang login
        if ($cart->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $cart->catatan = $request->catatan;
        $cart->save();

        return back()->with('success', 'Catatan berhasil diperbarui');
    }

    /**
     * Hitung total keranjang (AJAX)
     * 
     * Return JSON:
     * {
     *   "total_items": 5,
     *   "total_harga": 150000,
     *   "total_harga_format": "Rp 150.000"
     * }
     */
    public function summary()
    {
        $userId = Auth::id();
        $cartItems = Cart::with('produk')
            ->where('user_id', $userId)
            ->get();

        // Hitung hanya item yang valid
        $validItems = $cartItems->filter(fn($item) => $item->isValid());
        $totalItems = $validItems->sum('jumlah');
        $totalHarga = $validItems->sum(fn($item) => $item->subtotal);

        return response()->json([
            'total_items' => $totalItems,
            'total_harga' => $totalHarga,
            'total_harga_format' => 'Rp ' . number_format($totalHarga, 0, ',', '.')
        ]);
    }

    /**
     * Toggle selection item cart
     * 
     * Request:
     * - is_selected (boolean)
     */
    public function toggleSelection(Request $request, $cartId)
    {
        $request->validate([
            'is_selected' => 'required|boolean'
        ]);

        $cart = Cart::findOrFail($cartId);

        // Pastikan cart milik user yang login
        if ($cart->user_id !== Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $cart->is_selected = $request->is_selected;
        $cart->save();

        return response()->json([
            'success' => true,
            'message' => 'Status produk berhasil diperbarui'
        ]);
    }

    /**
     * Toggle selection semua item dari pedagang tertentu
     */
    public function togglePedagangSelection(Request $request, $pedagangId)
    {
        $request->validate([
            'is_selected' => 'required|boolean'
        ]);

        $userId = Auth::id();

        // Update semua cart items dari pedagang ini milik user
        Cart::where('user_id', $userId)
            ->whereHas('produk', function($query) use ($pedagangId) {
                $query->where('user_id', $pedagangId);
            })
            ->update(['is_selected' => $request->is_selected]);

        return response()->json([
            'success' => true,
            'message' => 'Semua produk dari pedagang berhasil diperbarui'
        ]);
    }
}
