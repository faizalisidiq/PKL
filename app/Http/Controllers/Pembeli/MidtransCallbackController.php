<?php

namespace App\Http\Controllers\Pembeli;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\NotifikasiPesanan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Notification as MidtransNotification;

class MidtransCallbackController extends Controller
{
    public function handle(Request $request)
    {
        try {
            return $this->processCallback($this->buildPayload($request));
        } catch (\Throwable $e) {
            Log::error('Midtrans callback error: ' . $e->getMessage(), [
                'payload' => $request->all(),
            ]);

            return response()->json(['message' => 'Error'], 500);
        }
    }

    public function simulate(Request $request, string $paymentReference)
    {
        if (!app()->environment('local')) {
            return response()->json(['message' => 'Simulasi hanya tersedia di local environment'], 403);
        }

        $data = $request->validate([
            'transaction_status' => 'nullable|string|in:settlement,capture,pending,challenge,deny,cancel,expire',
            'fraud_status' => 'nullable|string|in:accept,challenge,deny',
            'payment_type' => 'nullable|string|max:50',
            'transaction_id' => 'nullable|string|max:100',
            'gross_amount' => 'nullable|integer|min:0',
            'settlement_time' => 'nullable|date',
        ]);

        return $this->processCallback([
            'payment_reference' => $paymentReference,
            'transaction_status' => $data['transaction_status'] ?? 'settlement',
            'fraud_status' => $data['fraud_status'] ?? 'accept',
            'payment_type' => $data['payment_type'] ?? 'bank_transfer',
            'transaction_id' => $data['transaction_id'] ?? ('SIM-' . now()->format('YmdHis')),
            'transaction_time' => now()->toDateTimeString(),
            'settlement_time' => $data['settlement_time'] ?? now()->toDateTimeString(),
            'gross_amount' => $data['gross_amount'] ?? 0,
        ]);
    }

    private function buildPayload(Request $request): array
    {
        $payload = [
            'payment_reference' => $request->input('order_id', $request->input('payment_reference')),
            'transaction_status' => $request->input('transaction_status'),
            'fraud_status' => $request->input('fraud_status'),
            'payment_type' => $request->input('payment_type'),
            'transaction_id' => $request->input('transaction_id'),
            'transaction_time' => $request->input('transaction_time'),
            'settlement_time' => $request->input('settlement_time'),
            'gross_amount' => (int) $request->input('gross_amount', 0),
        ];

        try {
            $notification = new MidtransNotification();

            $payload = [
                'payment_reference' => $notification->order_id ?? $payload['payment_reference'],
                'transaction_status' => $notification->transaction_status ?? $payload['transaction_status'],
                'fraud_status' => $notification->fraud_status ?? $payload['fraud_status'],
                'payment_type' => $notification->payment_type ?? $payload['payment_type'],
                'transaction_id' => $notification->transaction_id ?? $payload['transaction_id'],
                'transaction_time' => $notification->transaction_time ?? $payload['transaction_time'],
                'settlement_time' => $notification->settlement_time ?? $payload['settlement_time'],
                'gross_amount' => (int) ($notification->gross_amount ?? $payload['gross_amount']),
            ];
        } catch (\Throwable $e) {
            Log::debug('Midtrans notification object unavailable, using request payload', [
                'error' => $e->getMessage(),
            ]);
        }

        return $payload;
    }

    private function processCallback(array $payload)
    {
        $paymentReference = $payload['payment_reference'] ?? null;
        $transactionStatus = $payload['transaction_status'] ?? null;
        $fraudStatus = $payload['fraud_status'] ?? null;
        $paymentType = $payload['payment_type'] ?? null;
        $transactionId = $payload['transaction_id'] ?? null;
        $settlementTime = $payload['settlement_time'] ?? null;
        $grossAmount = (int) ($payload['gross_amount'] ?? 0);

        if (!$paymentReference) {
            return response()->json(['message' => 'Order ID tidak ditemukan'], 422);
        }

        $orders = Order::with(['orderItems.produk'])
            ->where('payment_reference', $paymentReference)
            ->get();

        if ($orders->isEmpty()) {
            return response()->json(['message' => 'Order tidak ditemukan'], 404);
        }

        $paidOrders = [];
        $cancelledOrders = [];

        DB::transaction(function () use (&$paidOrders, &$cancelledOrders, $orders, $transactionStatus, $fraudStatus, $paymentType, $transactionId, $settlementTime, $grossAmount, $paymentReference) {
            $successStatuses = ['capture', 'settlement'];
            $failedStatuses = ['deny', 'cancel', 'expire'];

            foreach ($orders as $order) {
                $currentTotal = (int) round((float) $order->total_harga);

                if ($grossAmount > 0 && $currentTotal !== $grossAmount) {
                    Log::warning('Midtrans gross amount mismatch', [
                        'payment_reference' => $paymentReference,
                        'order_id' => $order->order_id,
                        'order_total' => $currentTotal,
                        'gross_amount' => $grossAmount,
                    ]);
                }

                if (in_array($transactionStatus, $successStatuses, true) && $fraudStatus !== 'challenge') {
                    $wasPaidBefore = in_array($order->payment_status, ['paid', 'settlement', 'capture'], true);

                    $order->payment_status = 'paid';
                    $order->payment_method = $paymentType;
                    $order->midtrans_transaction_id = $transactionId;
                    $order->payment_paid_at = $settlementTime ? Carbon::parse($settlementTime) : now();
                    $order->save();

                    if (!$wasPaidBefore) {
                        $paidOrders[] = $order;
                    }

                    continue;
                }

                if ($transactionStatus === 'pending') {
                    $order->payment_status = 'pending';
                    $order->payment_method = $paymentType;
                    $order->midtrans_transaction_id = $transactionId;
                    $order->save();
                    continue;
                }

                if ($fraudStatus === 'challenge') {
                    $order->payment_status = 'challenge';
                    $order->payment_method = $paymentType;
                    $order->midtrans_transaction_id = $transactionId;
                    $order->save();
                    continue;
                }

                if (
                    in_array($transactionStatus, $failedStatuses, true)
                    && $order->status === 'pending'
                    && !in_array($order->payment_status, ['paid', 'settlement', 'capture'], true)
                ) {
                    foreach ($order->orderItems as $item) {
                        if ($item->produk) {
                            $item->produk->increment('stok', $item->jumlah);
                        }
                    }

                    $order->status = 'dibatalkan';
                    $order->alasan_batal = 'Pembayaran Midtrans ' . $transactionStatus;
                    $order->payment_status = $transactionStatus;
                    $order->payment_method = $paymentType;
                    $order->midtrans_transaction_id = $transactionId;
                    $order->save();

                    $cancelledOrders[] = [
                        'order' => $order,
                        'reason' => 'Pembayaran Midtrans ' . $transactionStatus,
                    ];
                }
            }
        });

        foreach ($paidOrders as $order) {
            NotifikasiPesanan::kirimNotifikasiMasukPedagang($order);
        }

        foreach ($cancelledOrders as $item) {
            NotifikasiPesanan::kirimNotifikasiDibatalkanPedagang($item['order'], $item['reason']);
        }

        return response()->json([
            'message' => 'Simulasi diterima',
            'payment_reference' => $paymentReference,
            'transaction_status' => $transactionStatus,
            'updated_orders' => $orders->count(),
            'paid_orders' => count($paidOrders),
            'cancelled_orders' => count($cancelledOrders),
        ], 200);
    }
}