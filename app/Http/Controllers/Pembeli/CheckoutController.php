<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $cartItems = Cart::where('user_id', $userId)
            ->where('is_selected', true)
            ->with(['produk.user', 'produk.lapak'])
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Tidak ada produk yang dipilih untuk checkout!');
        }

        $invalidItems = [];
        foreach ($cartItems as $item) {
            if (!$item->produk->is_available || $item->produk->stok < $item->jumlah) {
                $invalidItems[] = $item->produk->nama_produk;
            }
        }

        if (!empty($invalidItems)) {
            return redirect()->route('cart.index')
                ->with('error', 'Beberapa produk tidak tersedia: ' . implode(', ', $invalidItems));
        }

        $groupByPedagang = $cartItems->groupBy(function ($item) {
            return $item->produk->user_id;
        });

        $orderSummary = [];
        $grandTotal = 0;

        foreach ($groupByPedagang as $items) {
            $pedagang = $items->first()->produk->user;
            $lapak = $items->first()->produk->lapak;

            $subtotal = $items->sum(function ($item) {
                return $item->harga_satuan * $item->jumlah;
            });

            $orderSummary[] = [
                'pedagang' => $pedagang,
                'lapak' => $lapak,
                'items' => $items,
                'subtotal' => $subtotal,
                'subtotal_format' => 'Rp ' . number_format($subtotal, 0, ',', '.'),
            ];

            $grandTotal += $subtotal;
        }

        $paymentReference = 'CHK-' . $userId . '-' . now()->format('YmdHis');
        $snapToken = null;

        try {
            $paymentItems = $cartItems->map(function ($item) {
                return [
                    'id' => (string) $item->produk_id,
                    'price' => (int) round($item->harga_satuan),
                    'quantity' => (int) $item->jumlah,
                    'name' => Str::limit($item->produk->nama_produk, 50, ''),
                ];
            })->values()->all();

            $snapToken = Snap::getSnapToken([
                'transaction_details' => [
                    'order_id' => $paymentReference,
                    'gross_amount' => (int) round($grandTotal),
                ],
                'customer_details' => [
                    'first_name' => Auth::user()->name,
                    'last_name' => '',
                    'email' => Auth::user()->email,
                    'phone' => Auth::user()->no_telp ?? null,
                ],
                'item_details' => $paymentItems,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Gagal membuat Snap token Midtrans checkout', [
                'user_id' => $userId,
                'order_id' => $paymentReference,
                'error' => $e->getMessage(),
            ]);
        }

        return view('pembeli.checkout.index', [
            'orderSummary' => $orderSummary,
            'grandTotal' => $grandTotal,
            'grandTotalFormat' => 'Rp ' . number_format($grandTotal, 0, ',', '.'),
            'snapToken' => $snapToken,
            'paymentReference' => $paymentReference,
            'midtransIsProduction' => (bool) env('MIDTRANS_IS_PRODUCTION', false),
            'midtransMerchantName' => env('MIDTRANS_MERCHANT_NAME', config('app.name')),
        ]);
    }

    public function process(Request $request)
    {
        $validasi = $request->validate([
            'catatan' => 'nullable|string|max:500',
            'payment_reference' => 'required|string|max:100',
        ], [
            'catatan.max' => 'Catatan maksimal 500 karakter',
            'payment_reference.required' => 'Referensi pembayaran tidak ditemukan',
        ]);

        $userId = Auth::id();

        $cartItems = Cart::where('user_id', $userId)
            ->where('is_selected', true)
            ->with(['produk.user', 'produk.lapak'])
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Tidak ada produk yang dipilih untuk checkout!');
        }

        $groupByPedagang = $cartItems->groupBy(function ($item) {
            return $item->produk->user_id;
        });

        DB::beginTransaction();

        try {
            $createdOrders = [];

            foreach ($groupByPedagang as $pedagangId => $items) {
                $lapak = $items->first()->produk->lapak;
                $lapakId = $lapak->lapak_id;

                foreach ($items as $item) {
                    $produk = Produk::lockForUpdate()->find($item->produk_id);

                    if (!$produk->is_available || $produk->stok < $item->jumlah) {
                        throw new \Exception("Produk {$produk->nama_produk} tidak tersedia atau stok tidak cukup");
                    }
                }

                $totalHarga = $items->sum(function ($item) {
                    return $item->harga_satuan * $item->jumlah;
                });

                $order = Order::create([
                    'order_number' => Order::generateOrderNumber(),
                    'pembeli_id' => $userId,
                    'user_id' => $pedagangId,
                    'lapak_id' => $lapakId,
                    'total_harga' => $totalHarga,
                    'status' => 'pending',
                    'payment_reference' => $validasi['payment_reference'],
                    'payment_status' => 'pending',
                    'tanggal_order' => now(),
                    'waktu_ambil' => null,
                    'catatan_pembeli' => $validasi['catatan'] ?? null,
                ]);

                foreach ($items as $item) {
                    OrderItem::create([
                        'order_id' => $order->order_id,
                        'produk_id' => $item->produk_id,
                        'nama_produk' => $item->produk->nama_produk,
                        'jumlah' => $item->jumlah,
                        'harga_satuan' => $item->harga_satuan,
                        'subtotal' => $item->harga_satuan * $item->jumlah,
                        'catatan' => $item->catatan,
                    ]);

                    $produk = Produk::find($item->produk_id);
                    $produk->decrement('stok', $item->jumlah);

                    $item->delete();
                }

                $createdOrders[] = $order;
            }

            DB::commit();

            if (count($createdOrders) === 1) {
                return redirect()->route('pembeli.orders.show', $createdOrders[0]->order_id)
                    ->with('success', 'Pesanan berhasil dibuat! Order Number: ' . $createdOrders[0]->order_number);
            }

            return redirect()->route('pembeli.orders.index')
                ->with('success', count($createdOrders) . ' pesanan berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->route('cart.index')
                ->with('error', 'Gagal membuat pesanan: ' . $e->getMessage());
        }
    }
}
