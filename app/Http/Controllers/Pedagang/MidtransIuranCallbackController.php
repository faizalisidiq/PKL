<?php

namespace App\Http\Controllers\Pedagang;

use App\Http\Controllers\Controller;
use App\Models\IuranBulanan;
use App\Models\IuranOperasional;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Notification;

class MidtransIuranCallbackController extends Controller
{
    public function handle(Request $request)
    {
        try {
            $notification = new Notification();

            $paymentReference = $notification->order_id ?? $request->input('order_id');
            $transactionStatus = $notification->transaction_status ?? $request->input('transaction_status');
            $fraudStatus = $notification->fraud_status ?? $request->input('fraud_status');
            $paymentType = $notification->payment_type ?? $request->input('payment_type');
            $transactionId = $notification->transaction_id ?? $request->input('transaction_id');
            $settlementTime = $notification->settlement_time ?? $request->input('settlement_time');
            $grossAmount = (int) ($notification->gross_amount ?? $request->input('gross_amount', 0));

            if (!$paymentReference) {
                return response()->json(['message' => 'Order ID tidak ditemukan'], 422);
            }

            $iuran = IuranBulanan::where('payment_reference', $paymentReference)->first();
            $iuranOperasional = $iuran ? null : IuranOperasional::where('payment_reference', $paymentReference)->first();

            if (!$iuran && !$iuranOperasional) {
                return response()->json(['message' => 'Iuran tidak ditemukan'], 404);
            }

            DB::transaction(function () use ($iuran, $iuranOperasional, $transactionStatus, $fraudStatus, $paymentType, $transactionId, $settlementTime, $grossAmount, $paymentReference) {
                $successStatuses = ['capture', 'settlement'];
                $failedStatuses = ['deny', 'cancel', 'expire'];

                if ($iuran) {
                    $nominal = (int) $iuran->nominal;

                    if ($grossAmount > 0 && $nominal !== $grossAmount) {
                        Log::warning('Midtrans gross amount mismatch for iuran', [
                            'payment_reference' => $paymentReference,
                            'iuran_id' => $iuran->iuran_id,
                            'nominal' => $nominal,
                            'gross_amount' => $grossAmount,
                        ]);
                    }

                    if (in_array($transactionStatus, $successStatuses, true) && $fraudStatus !== 'challenge') {
                        $iuran->status = 'lunas';
                        $iuran->payment_status = 'paid';
                        $iuran->payment_method = $paymentType;
                        $iuran->midtrans_transaction_id = $transactionId;
                        $iuran->payment_paid_at = $settlementTime ? Carbon::parse($settlementTime) : now();
                        $iuran->tanggal_bayar = $settlementTime ? Carbon::parse($settlementTime) : now();
                        $iuran->save();
                        return;
                    }

                    if ($transactionStatus === 'pending') {
                        $iuran->payment_status = 'pending';
                        $iuran->payment_method = $paymentType;
                        $iuran->midtrans_transaction_id = $transactionId;
                        $iuran->save();
                        return;
                    }

                    if ($fraudStatus === 'challenge') {
                        $iuran->payment_status = 'challenge';
                        $iuran->payment_method = $paymentType;
                        $iuran->midtrans_transaction_id = $transactionId;
                        $iuran->save();
                        return;
                    }

                    if (in_array($transactionStatus, $failedStatuses, true) && $iuran->status !== 'lunas') {
                        $iuran->payment_status = $transactionStatus;
                        $iuran->payment_method = $paymentType;
                        $iuran->midtrans_transaction_id = $transactionId;
                        $iuran->save();
                    }

                    return;
                }

                $nominalOperasional = (int) $iuranOperasional->nominal;

                if ($grossAmount > 0 && $nominalOperasional !== $grossAmount) {
                    Log::warning('Midtrans gross amount mismatch for iuran operasional', [
                        'payment_reference' => $paymentReference,
                        'iuran_operasional_id' => $iuranOperasional->iuran_operasional_id,
                        'nominal' => $nominalOperasional,
                        'gross_amount' => $grossAmount,
                    ]);
                }

                if (in_array($transactionStatus, $successStatuses, true) && $fraudStatus !== 'challenge') {
                    $iuranOperasional->status = 'lunas';
                    $iuranOperasional->payment_status = 'paid';
                    $iuranOperasional->payment_method = $paymentType;
                    $iuranOperasional->midtrans_transaction_id = $transactionId;
                    $iuranOperasional->payment_paid_at = $settlementTime ? Carbon::parse($settlementTime) : now();
                    $iuranOperasional->tanggal_bayar = $settlementTime ? Carbon::parse($settlementTime) : now();
                    $iuranOperasional->save();
                    return;
                }

                if ($transactionStatus === 'pending') {
                    $iuranOperasional->payment_status = 'pending';
                    $iuranOperasional->payment_method = $paymentType;
                    $iuranOperasional->midtrans_transaction_id = $transactionId;
                    $iuranOperasional->save();
                    return;
                }

                if ($fraudStatus === 'challenge') {
                    $iuranOperasional->payment_status = 'challenge';
                    $iuranOperasional->payment_method = $paymentType;
                    $iuranOperasional->midtrans_transaction_id = $transactionId;
                    $iuranOperasional->save();
                    return;
                }

                if (in_array($transactionStatus, $failedStatuses, true) && $iuranOperasional->status !== 'lunas') {
                    $iuranOperasional->payment_status = $transactionStatus;
                    $iuranOperasional->payment_method = $paymentType;
                    $iuranOperasional->midtrans_transaction_id = $transactionId;
                    $iuranOperasional->save();
                }
            });

            return response()->json(['message' => 'Notifikasi iuran diterima'], 200);
        } catch (\Throwable $e) {
            Log::error('Midtrans iuran callback error: ' . $e->getMessage(), [
                'payload' => $request->all(),
            ]);

            return response()->json(['message' => 'Error'], 500);
        }
    }
}
