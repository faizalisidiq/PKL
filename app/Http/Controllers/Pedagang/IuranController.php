<?php

namespace App\Http\Controllers\Pedagang;

use App\Http\Controllers\Controller;
use App\Models\IuranBulanan;
use App\Models\IuranOperasional;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Midtrans\Snap;

class IuranController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $nextSabtu = $this->getNextSabtu();

        $existingTagihan = IuranBulanan::where('user_id', $user->user_id)
            ->where('tanggal_sabtu', $nextSabtu->format('Y-m-d'))
            ->first();

        if (!$existingTagihan) {
            $existingTagihan = IuranBulanan::create([
                'user_id' => $user->user_id,
                'rombong_id' => $user->rombong->rombong_id ?? null,
                'tanggal_sabtu' => $nextSabtu->format('Y-m-d'),
                'nominal' => 5000,
                'status' => 'belum_bayar',
                'keterangan' => 'Tagihan iuran otomatis untuk Sabtu terdekat',
            ]);
        }
        
        // Ambil semua iuran user ini
        $iuranBelumBayar = IuranBulanan::where('user_id', $user->user_id)
                                        ->where('status', 'belum_bayar')
                                        ->orderBy('tanggal_sabtu', 'desc')
                                        ->get();
        
        $iuranLunas = IuranBulanan::where('user_id', $user->user_id)
                                    ->where('status', 'lunas')
                                    ->orderBy('tanggal_sabtu', 'desc')
                                    ->limit(10)
                                    ->get();

        $operasionalTercatat = IuranOperasional::where('user_id', $user->user_id)
            ->with(['rombong.lapak'])
            ->orderByDesc('tanggal_operasional')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        $operasionalBelumBayar = IuranOperasional::where('user_id', $user->user_id)
            ->where('status', 'belum_bayar')
            ->get();

        $operasionalLunas = IuranOperasional::where('user_id', $user->user_id)
            ->where('status', 'lunas')
            ->get();

        $snapTokens = [];
        $operasionalSnapTokens = [];

        foreach ($iuranBelumBayar as $iuran) {
            if (!$iuran->payment_reference) {
                $iuran->payment_reference = 'IUR-' . $iuran->iuran_id . '-' . now()->format('YmdHis');
                $iuran->payment_status = 'pending';
                $iuran->save();
            }

            try {
                $snapTokens[$iuran->iuran_id] = Snap::getSnapToken([
                    'transaction_details' => [
                        'order_id' => $iuran->payment_reference,
                        'gross_amount' => (int) $iuran->nominal,
                    ],
                    'customer_details' => [
                        'first_name' => $user->name,
                        'last_name' => '',
                        'email' => $user->email,
                        'phone' => $user->no_telp ?? null,
                    ],
                    'item_details' => [[
                        'id' => (string) $iuran->iuran_id,
                        'price' => (int) $iuran->nominal,
                        'quantity' => 1,
                        'name' => 'Iuran ' . optional($iuran->tanggal_sabtu)->format('d-m-Y'),
                    ]],
                    'enabled_payments' => ['qris', 'gopay'],
                ]);
            } catch (\Throwable $e) {
                Log::warning('Gagal membuat Snap token iuran', [
                    'iuran_id' => $iuran->iuran_id,
                    'payment_reference' => $iuran->payment_reference,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        foreach ($operasionalBelumBayar as $operasional) {
            if (!$operasional->payment_reference) {
                $operasional->payment_reference = 'OP-' . $operasional->iuran_operasional_id . '-' . now()->format('YmdHis');
                $operasional->payment_status = 'pending';
                $operasional->save();
            }

            try {
                $operasionalSnapTokens[$operasional->iuran_operasional_id] = Snap::getSnapToken([
                    'transaction_details' => [
                        'order_id' => $operasional->payment_reference,
                        'gross_amount' => (int) $operasional->nominal,
                    ],
                    'customer_details' => [
                        'first_name' => $user->name,
                        'last_name' => '',
                        'email' => $user->email,
                        'phone' => $user->no_telp ?? null,
                    ],
                    'item_details' => [[
                        'id' => 'OP-' . $operasional->iuran_operasional_id,
                        'price' => (int) $operasional->nominal,
                        'quantity' => 1,
                        'name' => 'Iuran Operasional ' . optional($operasional->tanggal_operasional)->format('d-m-Y'),
                    ]],
                    'enabled_payments' => ['qris', 'gopay'],
                ]);
            } catch (\Throwable $e) {
                Log::warning('Gagal membuat Snap token iuran operasional', [
                    'iuran_operasional_id' => $operasional->iuran_operasional_id,
                    'payment_reference' => $operasional->payment_reference,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $totalHutang = $iuranBelumBayar->sum('nominal');
        $jumlahHutang = $iuranBelumBayar->count();
        
        return view('user.iuran', compact(
            'iuranBelumBayar',
            'iuranLunas',
            'totalHutang',
            'jumlahHutang',
            'operasionalTercatat',
            'operasionalBelumBayar',
            'operasionalLunas',
            'operasionalSnapTokens',
            'snapTokens',
            'nextSabtu'
        ))
            ->with('midtransIsProduction', (bool) env('MIDTRANS_IS_PRODUCTION', false))
            ->with('midtransMerchantName', env('MIDTRANS_MERCHANT_NAME', config('app.name')));
    }

    private function getNextSabtu(): Carbon
    {
        $tanggal = now()->startOfDay();

        if ($tanggal->isSaturday()) {
            return $tanggal;
        }

        return $tanggal->next(Carbon::SATURDAY)->startOfDay();
    }
}