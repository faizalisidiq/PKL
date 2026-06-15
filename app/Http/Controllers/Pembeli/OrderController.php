<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Services\NotifikasiPesanan;

class OrderController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $orders = Order::where('pembeli_id', $userId)
            ->with(['pedagang', 'lapak', 'orderItems.produk.user'])
            ->orderBy('tanggal_order', 'desc')
            ->get();
        return view('pembeli.orders.index', compact('orders'));

    }

    public function show($orderId)
    {
        $userId = Auth::id();

        $order = Order::findOrFail($orderId);

        if($order->pembeli_id !== $userId){
            abort(403, 'Anda tidak memiliki akses ke pesanan ini!');
        }

        $order->load(['pedagang', 'lapak', 'orderItems.produk']);

        return view('pembeli.orders.show', compact('order'));
    }

    public function cancel($orderId)
    {
        $userId = Auth::id();

        $order = Order::findOrFail($orderId);

        if($order->pembeli_id !== $userId){
            abort(403, 'Anda tidak memiliki akses ke pesanan ini!');
        }

        if($order->status !== 'pending'){
            return back()->with('error', 'Pesanan tidak bisa dibatalkan (status: ' . $order->status . ')');
        }

        $order->status = 'canceled';
        $order->save();

        NotifikasiPesanan::kirimNotifikasiDibatalkanPedagang($order, 'Dibatalkan oleh pembeli');

        return back()->with('success', 'Pesanan berhasil dibatalkan!');
    }
}
