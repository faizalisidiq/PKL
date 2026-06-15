<?php

namespace App\Services;

use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class NotifikasiPesanan
{
    public static function kirimUpdateStatus(Order $order, string $statusBaru): bool
    {
        try {
            $order->loadMissing(['pembeli', 'lapak', 'orderItems.produk']);

            $pembeli = $order->pembeli;
            if (!$pembeli) {
                return false;
            }

            $phone = $pembeli->no_telp ?? $pembeli->whatsapp ?? $pembeli->phone ?? null;
            if (!$phone) {
                return false;
            }

            $lapakName = $order->lapak?->nama_lapak ?? 'lapak Anda';
            $orderNumber = $order->order_number ?? '-';

            $pesan = match ($statusBaru) {
                'dikonfirmasi' => self::formatPesanDiproses($pembeli->name, $orderNumber, $lapakName),
                'siap' => self::formatPesanSiap($pembeli->name, $orderNumber, $lapakName),
                'selesai' => self::formatPesanSelesai($pembeli->name, $orderNumber, $lapakName),
                'dibatalkan' => self::formatPesanDibatalkan($pembeli->name, $orderNumber, $lapakName),
                default => null,
            };

            if (!$pesan) {
                return false;
            }

            $result = NotifikasiKehadiran::kirimWAMessage($phone, $pesan);

            if (!empty($result['success'])) {
                Log::info('Notifikasi pesanan terkirim', [
                    'order_id' => $order->order_id,
                    'order_number' => $orderNumber,
                    'status' => $statusBaru,
                    'phone' => $phone,
                ]);

                return true;
            }

            Log::warning('Gagal kirim notifikasi pesanan', [
                'order_id' => $order->order_id,
                'order_number' => $orderNumber,
                'status' => $statusBaru,
                'phone' => $phone,
                'response' => $result,
            ]);

            return false;
        } catch (\Throwable $e) {
            Log::error('Error notifikasi pesanan: ' . $e->getMessage(), [
                'order_id' => $order->order_id ?? null,
                'status' => $statusBaru,
            ]);

            return false;
        }
    }

    public static function kirimNotifikasiMasukPedagang(Order $order): bool
    {
        try {
            $order->loadMissing(['pembeli', 'lapak']);

            $pedagang = User::find($order->user_id);
            if (!$pedagang) {
                return false;
            }

            $phone = $pedagang->no_telp ?? $pedagang->whatsapp ?? $pedagang->phone ?? null;
            if (!$phone) {
                return false;
            }

            $orderNumber = $order->order_number ?? '-';
            $lapakName = $order->lapak?->nama_lapak ?? 'lapak Anda';
            $namaPembeli = $order->pembeli?->name ?? 'Pembeli';
            $totalHarga = 'Rp ' . number_format((float) $order->total_harga, 0, ',', '.');

            $pesan = "🛒 *Pesanan Masuk*\n\nHalo {$pedagang->name},\n\nAda pesanan baru yang sudah *dibayar* dan siap diproses.\n\nNo. Order: *{$orderNumber}*\nPembeli: *{$namaPembeli}*\nLapak: *{$lapakName}*\nTotal: *{$totalHarga}*\n\nSilakan cek detail pesanan di dashboard pedagang.";

            $result = NotifikasiKehadiran::kirimWAMessage($phone, $pesan);

            if (!empty($result['success'])) {
                Log::info('Notifikasi pesanan masuk terkirim ke pedagang', [
                    'order_id' => $order->order_id,
                    'order_number' => $orderNumber,
                    'phone' => $phone,
                ]);

                return true;
            }

            Log::warning('Gagal kirim notifikasi pesanan masuk ke pedagang', [
                'order_id' => $order->order_id,
                'order_number' => $orderNumber,
                'phone' => $phone,
                'response' => $result,
            ]);

            return false;
        } catch (\Throwable $e) {
            Log::error('Error notifikasi pesanan masuk pedagang: ' . $e->getMessage(), [
                'order_id' => $order->order_id ?? null,
            ]);

            return false;
        }
    }

    public static function kirimNotifikasiDibatalkanPedagang(Order $order, string $alasan = 'Pesanan dibatalkan'): bool
    {
        try {
            $order->loadMissing(['pembeli', 'lapak']);

            $pedagang = User::find($order->user_id);
            if (!$pedagang) {
                return false;
            }

            $phone = $pedagang->no_telp ?? $pedagang->whatsapp ?? $pedagang->phone ?? null;
            if (!$phone) {
                return false;
            }

            $orderNumber = $order->order_number ?? '-';
            $lapakName = $order->lapak?->nama_lapak ?? 'lapak Anda';
            $namaPembeli = $order->pembeli?->name ?? 'Pembeli';

            $pesan = "❌ *Pesanan Dibatalkan*\n\nHalo {$pedagang->name},\n\nAda pesanan yang *dibatalkan*.\n\nNo. Order: *{$orderNumber}*\nPembeli: *{$namaPembeli}*\nLapak: *{$lapakName}*\nAlasan: *{$alasan}*\n\nSilakan cek dashboard pedagang untuk detail lengkapnya.";

            $result = NotifikasiKehadiran::kirimWAMessage($phone, $pesan);

            if (!empty($result['success'])) {
                Log::info('Notifikasi pesanan dibatalkan terkirim ke pedagang', [
                    'order_id' => $order->order_id,
                    'order_number' => $orderNumber,
                    'phone' => $phone,
                ]);

                return true;
            }

            Log::warning('Gagal kirim notifikasi pesanan dibatalkan ke pedagang', [
                'order_id' => $order->order_id,
                'order_number' => $orderNumber,
                'phone' => $phone,
                'response' => $result,
            ]);

            return false;
        } catch (\Throwable $e) {
            Log::error('Error notifikasi pesanan dibatalkan pedagang: ' . $e->getMessage(), [
                'order_id' => $order->order_id ?? null,
            ]);

            return false;
        }
    }

    private static function formatPesanDiproses(string $namaPembeli, string $orderNumber, string $lapakName): string
    {
        return "🛍️ *Update Pesanan*\n\nHalo {$namaPembeli},\n\nPesanan Anda *{$orderNumber}* di *{$lapakName}* sudah *diproses*.\n\nMohon tunggu informasi berikutnya hingga pesanan siap diambil.\n\nTerima kasih sudah berbelanja di PKL Subuh Berkah.";
    }

    private static function formatPesanSiap(string $namaPembeli, string $orderNumber, string $lapakName): string
    {
        return "✅ *Pesanan Siap Diambil*\n\nHalo {$namaPembeli},\n\nPesanan Anda *{$orderNumber}* di *{$lapakName}* sudah *siap diambil*.\n\nSilakan datang ke lapak untuk mengambil pesanan Anda.\n\nTerima kasih.";
    }

    private static function formatPesanSelesai(string $namaPembeli, string $orderNumber, string $lapakName): string
    {
        return "🎉 *Pesanan Selesai*\n\nHalo {$namaPembeli},\n\nPesanan Anda *{$orderNumber}* di *{$lapakName}* sudah *selesai*.\n\nTerima kasih telah berbelanja di PKL Subuh Berkah.";
    }

    private static function formatPesanDibatalkan(string $namaPembeli, string $orderNumber, string $lapakName): string
    {
        return "❌ *Pesanan Dibatalkan*\n\nHalo {$namaPembeli},\n\nPesanan Anda *{$orderNumber}* di *{$lapakName}* telah *dibatalkan* karena masih belum diproses.\n\nJika ingin, silakan buat pesanan baru kembali.\n\nTerima kasih.";
    }
}