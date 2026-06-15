<?php

namespace App\Http\Controllers\Pedagang;

use App\Http\Controllers\Controller;
use App\Models\Lapak;
use App\Models\Produk;
use App\Models\rombong;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();

        // Query dasar produk user
        $query = Produk::with(['user', 'lapak'])
            ->where('user_id', $userId);

        // Filter berdasarkan search
        if ($request->has('search') && $request->search != '') {
            $query->where('nama_produk', 'like', '%' . $request->search . '%');
        }

        // Filter berdasarkan status
        if ($request->has('status') && $request->status != '') {
            $query->where('is_available', $request->status === 'aktif');
        }

        // Ambil produk dengan pagination
        $produks = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('user.produk.index', compact('produks'));
    }

    public function create()
    {
        $userId = Auth::id();
        
        // Ambil lapak dari rombong user (bisa lapak tetap atau sementara)
        $rombong = rombong::where('user_id', $userId)->first();
        
        // Validasi user punya rombong/lapak
        if (!$rombong || !$rombong->lapak_id) {
            return redirect()->route('user.dashboard')
                ->with('error', 'Anda belum memiliki lapak. Silakan hubungi admin.');
        }

        // Ambil lapak dari rombong user
        $lapak = Lapak::find($rombong->lapak_id);
        $lapaks = collect([$lapak]); // Wrap dalam collection untuk konsistensi dengan view

        return view('user.produk.create', compact('lapaks'));
    }

    public function store(Request $request)
    {
        $userId = Auth::id();

        // Check duplikat produk dengan nama yang sama untuk user ini
        $existingProduct = Produk::where('user_id', $userId)
            ->where('nama_produk', $request->nama_produk)
            ->first();

        if ($existingProduct) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Produk dengan nama "' . $request->nama_produk . '" sudah ada. Silakan gunakan nama yang berbeda.');
        }

        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:1000',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'foto_produk' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'kategori' => 'required|in:makanan,minuman,snack,lainnya',
            'lapak_id' => 'required|exists:lapaks,lapak_id'
        ], [
            'nama_produk.required' => 'Nama produk wajib diisi',
            'harga.required' => 'Harga wajib diisi',
            'stok.required' => 'Stok wajib diisi',
            'satuan.required' => 'Satuan wajib diisi (contoh: porsi, pcs, gelas)',
            'kategori.required' => 'Kategori wajib dipilih',
            'lapak_id.required' => 'Lapak wajib dipilih',
            'lapak_id.exists' => 'Lapak tidak valid',
        ]);

        // Generate slug unik
        $slug = Str::slug($validated['nama_produk']);
        $originalSlug = $slug;
        $count = 1;
        while (Produk::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        $fotoPath = null;
        if ($request->hasFile('foto_produk')) {
            $fotoPath = $request->file('foto_produk')->store('produk', 'public');
        }

        $produk = Produk::create([
            'nama_produk' => $validated['nama_produk'],
            'slug' => $slug,
            'deskripsi' => $validated['deskripsi'],
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
            'satuan' => $validated['satuan'],
            'foto_produk' => $fotoPath,
            'kategori' => $validated['kategori'],
            'user_id' => Auth::id(),
            'lapak_id' => $validated['lapak_id'],
            'is_available' => true,
        ]);

        return redirect()->route('pedagang.produk.index')
            ->with('success', 'Produk "' . $produk->nama_produk . '" berhasil ditambahkan!');
    }

    public function edit($produkId)
    {
        $userId = Auth::id();
        
        $produk = Produk::findOrFail($produkId);
        
        if ($produk->user_id !== $userId) {
            abort(403, 'Anda tidak memiliki akses ke produk ini');
        }

        // Ambil lapak dari rombong user
        $rombong = rombong::where('user_id', $userId)->first();
        $lapak = Lapak::find($rombong->lapak_id);
        $lapaks = collect([$lapak]);
        
        return view('user.produk.edit', compact('produk', 'lapaks'));
    }

    public function update(Request $request, $produkId)
    {
        $userId = Auth::id();
        
        $produk = Produk::findOrFail($produkId);
        
        // Validasi ownership
        if ($produk->user_id !== $userId) {
            abort(403, 'Anda tidak memiliki akses ke produk ini');
        }

        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:1000',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'foto_produk' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'kategori' => 'required|in:makanan,minuman,snack,lainnya',
            'lapak_id' => 'required|exists:lapaks,lapak_id',
            'is_available' => 'required|boolean',
        ]);

        // Update slug jika nama produk berubah
        if ($validated['nama_produk'] !== $produk->nama_produk) {
            $slug = Str::slug($validated['nama_produk']);
            $originalSlug = $slug;
            $count = 1;
            while (Produk::where('slug', $slug)->where('produk_id', '!=', $produkId)->exists()) {
                $slug = $originalSlug . '-' . $count;
                $count++;
            }
            $validated['slug'] = $slug;
        }

        // Handle upload foto baru
        if ($request->hasFile('foto_produk')) {
            if ($produk->foto_produk) {
                Storage::disk('public')->delete($produk->foto_produk);
            }
            $validated['foto_produk'] = $request->file('foto_produk')->store('produk', 'public');
        } else {
            // Jangan hapus foto lama jika tidak upload foto baru
            unset($validated['foto_produk']);
        }

        // Convert is_available to boolean
        $validated['is_available'] = (bool) $validated['is_available'];

        $produk->update($validated);

        return redirect()->route('pedagang.produk.index')
            ->with('success', 'Produk "' . $produk->nama_produk . '" berhasil diperbarui!');
    }

    public function destroy($produkId)
    {
        $userId = Auth::id();
        
        $produk = Produk::findOrFail($produkId);
        
        // Validasi ownership
        if ($produk->user_id !== $userId) {
            abort(403, 'Anda tidak memiliki akses ke produk ini');
        }
        
        $namaProduk = $produk->nama_produk;

        // Hapus foto jika ada
        if ($produk->foto_produk) {
            Storage::disk('public')->delete($produk->foto_produk);
        }

        // Hapus produk dari database
        $produk->delete();

        return redirect()->route('pedagang.produk.index')
            ->with('success', 'Produk "' . $namaProduk . '" berhasil dihapus!');
    }

    /**
     * Toggle ketersediaan produk
     */
    public function toggleAvailable($produkId)
    {
        $userId = Auth::id();
        
        $produk = Produk::findOrFail($produkId);
        
        if ($produk->user_id !== $userId) {
            abort(403, 'Anda tidak memiliki akses ke produk ini');
        }

        $produk->is_available = !$produk->is_available;
        $produk->save();

        $status = $produk->is_available ? 'tersedia' : 'tidak tersedia';

        return redirect()->back()
            ->with('success', 'Produk "' . $produk->nama_produk . '" sekarang ' . $status);
    }
}
