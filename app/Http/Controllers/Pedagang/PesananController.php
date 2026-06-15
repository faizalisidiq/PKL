<?php

namespace App\Http\Controllers\Pedagang;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Services\NotifikasiPesanan;

class PesananController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $pesanan = Order::where('user_id', $userId)
            ->with(['pembeli', 'lapak', 'orderItems.produk.user'])
            ->orderBy('tanggal_order', 'desc')
            ->get();

        return view('user.pesanan.index', compact('pesanan'));
    }

    public function show($orderId)
    {
        $userId = Auth::id();

        $pesanan = Order::findOrFail($orderId);

        if($pesanan->user_id !== $userId){
            abort(403, 'Anda tidak memiliki akses ke pesanan ini!');
        }

        $pesanan->load(['pembeli', 'lapak', 'orderItems.produk']);

        return view('user.pesanan.show', compact('pesanan'));
    }

    public function konfirmasi($orderId)
    {
        $userId = Auth::id();

        $pesanan = Order::findOrFail($orderId);

        if($pesanan->user_id !== $userId){
            abort(403, 'Anda tidak memiliki akses!');
        }

        if($pesanan->status !== 'pending'){
            return back()->with('error', 'Pesanan tidak bisa dikonfirmasi (status: ' . $pesanan->status . ')');
        }

        $pesanan->status = 'dikonfirmasi';
        $pesanan->save();

        NotifikasiPesanan::kirimUpdateStatus($pesanan, 'dikonfirmasi');

        return back()->with('success', 'Pesanan ' . $pesanan->order_number . ' berhasil dikonfirmasi');
    }

    public function siap($orderId)
    {
        $userId = Auth::id();

        $pesanan = Order::findOrFail($orderId);

        if($pesanan->user_id !== $userId){
            abort(403, 'Anda tidak memiliki akses!');
        }

        if($pesanan->status !== 'dikonfirmasi'){
            return back()->with('error', 'Pesanan harus dikonfirmasi dulu');
        }

        $pesanan->status = 'siap';
        $pesanan->save();

        NotifikasiPesanan::kirimUpdateStatus($pesanan, 'siap');

        return back()->with('success', 'Pesanan sudah siap diambil!');
    }

    public function selesai($orderId)
    {
        $userId = Auth::id();

        $pesanan = Order::findOrFail($orderId);

        if($pesanan->user_id !== $userId){
            abort(403, 'Anda tidak memiliki akses!');
        }

        if($pesanan->status !== 'siap'){
            return back()->with('error', 'Pesanan harus disiapkan terlebih dahulu!');
        }

        $pesanan->status = 'selesai';
        $pesanan->waktu_selesai = now();
        $pesanan->save();

        NotifikasiPesanan::kirimUpdateStatus($pesanan, 'selesai');

        return back()->with('success', 'Pesanan sudah selesai!');
    }

    public function batalkan($orderId)
    {
        $userId = Auth::id();

        $pesanan = Order::findOrFail($orderId);

        if($pesanan->user_id !== $userId){
            abort(403, 'Anda tidak memiliki akses!');
        }

        if($pesanan->status !== 'pending'){
            return back()->with('error', 'Pesanan tidak bisa dibatalkan (status: ' . $pesanan->status . ')');
        }

        // Kembalikan stok produk
        foreach($pesanan->orderItems as $item){
            $item->produk->increment('stok', $item->jumlah);
        }

        $pesanan->status = 'dibatalkan';
        $pesanan->save();

        NotifikasiPesanan::kirimUpdateStatus($pesanan, 'dibatalkan');

        return back()->with('success', 'Pesanan berhasil dibatalkan dan stok dikembalikan');
    }
}

