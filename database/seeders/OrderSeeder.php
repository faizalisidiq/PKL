<?php

namespace Database\Seeders;

use App\Models\Lapak;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $buyerA = User::where('email', 'pembeli1@example.com')->first();
        $buyerB = User::where('email', 'pembeli2@example.com')->first();
        $buyerC = User::where('email', 'pembeli3@example.com')->first();

        $pedagang1 = User::where('email', 'pedagang1@example.com')->first();
        $pedagang2 = User::where('email', 'pedagang2@example.com')->first();
        $pedagang3 = User::where('email', 'pedagang3@example.com')->first();
        $pedagang4 = User::where('email', 'pedagang4@example.com')->first();
        $pedagang5 = User::where('email', 'pedagang5@example.com')->first();
        $pedagang6 = User::where('email', 'pedagang6@example.com')->first();
        $pedagang7 = User::where('email', 'pedagang7@example.com')->first();
        $pedagang8 = User::where('email', 'pedagang8@example.com')->first();
        $pedagang9 = User::where('email', 'pedagang9@example.com')->first();
        $pedagang10 = User::where('email', 'pedagang10@example.com')->first();

        $lapakSatu = Lapak::where('nama_lapak', 'Space 1')->first();
        $lapakDua = Lapak::where('nama_lapak', 'Space 2')->first();
        $lapakTiga = Lapak::where('nama_lapak', 'Space 3')->first();
        $lapakEmpat = Lapak::where('nama_lapak', 'Space 4')->first();
        $lapakLima = Lapak::where('nama_lapak', 'Space 5')->first();
        $lapakEnam = Lapak::where('nama_lapak', 'Space 6')->first();
        $lapakTujuh = Lapak::where('nama_lapak', 'Space 7')->first();
        $lapakDelapan = Lapak::where('nama_lapak', 'Space 8')->first();
        $lapakSembilan = Lapak::where('nama_lapak', 'Space 9')->first();
        $lapakSepuluh = Lapak::where('nama_lapak', 'Space 10')->first();

        $sate = Produk::where('nama_produk', 'Sate Ayam Komplet')->first();
        $esTeh = Produk::where('nama_produk', 'Es Teh Manis')->first();
        $bubur = Produk::where('nama_produk', 'Bubur Ayam')->first();
        $tehHangat = Produk::where('nama_produk', 'Teh Hangat')->first();
        $kopi = Produk::where('nama_produk', 'Kopi Susu')->first();
        $roti = Produk::where('nama_produk', 'Roti Bakar Coklat')->first();
        $soto = Produk::where('nama_produk', 'Soto Ayam Komplit')->first();
        $mieAyam = Produk::where('nama_produk', 'Mie Ayam Bakso')->first();
        $bakso = Produk::where('nama_produk', 'Bakso Urat')->first();
        $nasiUduk = Produk::where('nama_produk', 'Nasi Uduk Komplit')->first();
        $martabak = Produk::where('nama_produk', 'Martabak Manis Coklat Keju')->first();
        $pecelLele = Produk::where('nama_produk', 'Pecel Lele Sambal Mantap')->first();
        $gorengan = Produk::where('nama_produk', 'Paket Gorengan Mix')->first();

        $orders = [
            [
                'buyer' => $buyerA,
                'merchant' => $pedagang1,
                'lapak' => $lapakSatu,
                'status' => 'pending',
                'items' => [
                    ['produk' => $sate, 'jumlah' => 2],
                    ['produk' => $esTeh, 'jumlah' => 2],
                ],
            ],
            [
                'buyer' => $buyerA,
                'merchant' => $pedagang2,
                'lapak' => $lapakDua,
                'status' => 'dikonfirmasi',
                'items' => [
                    ['produk' => $bubur, 'jumlah' => 1],
                    ['produk' => $tehHangat, 'jumlah' => 1],
                ],
            ],
            [
                'buyer' => $buyerB,
                'merchant' => $pedagang1,
                'lapak' => $lapakSatu,
                'status' => 'siap',
                'items' => [
                    ['produk' => $sate, 'jumlah' => 1],
                ],
            ],
            [
                'buyer' => $buyerB,
                'merchant' => $pedagang3,
                'lapak' => $lapakTiga,
                'status' => 'selesai',
                'items' => [
                    ['produk' => $kopi, 'jumlah' => 2],
                    ['produk' => $roti, 'jumlah' => 1],
                ],
            ],
            [
                'buyer' => $buyerA,
                'merchant' => $pedagang3,
                'lapak' => $lapakTiga,
                'status' => 'selesai',
                'items' => [
                    ['produk' => $kopi, 'jumlah' => 1],
                    ['produk' => $roti, 'jumlah' => 2],
                ],
            ],
            [
                'buyer' => $buyerC,
                'merchant' => $pedagang4,
                'lapak' => $lapakEmpat,
                'status' => 'pending',
                'items' => [
                    ['produk' => $soto, 'jumlah' => 1],
                ],
            ],
            [
                'buyer' => $buyerA,
                'merchant' => $pedagang5,
                'lapak' => $lapakLima,
                'status' => 'dikonfirmasi',
                'items' => [
                    ['produk' => $mieAyam, 'jumlah' => 2],
                ],
            ],
            [
                'buyer' => $buyerB,
                'merchant' => $pedagang6,
                'lapak' => $lapakEnam,
                'status' => 'siap',
                'items' => [
                    ['produk' => $bakso, 'jumlah' => 1],
                ],
            ],
            [
                'buyer' => $buyerC,
                'merchant' => $pedagang7,
                'lapak' => $lapakTujuh,
                'status' => 'selesai',
                'items' => [
                    ['produk' => $nasiUduk, 'jumlah' => 1],
                ],
            ],
            [
                'buyer' => $buyerA,
                'merchant' => $pedagang8,
                'lapak' => $lapakDelapan,
                'status' => 'pending',
                'items' => [
                    ['produk' => $martabak, 'jumlah' => 1],
                ],
            ],
            [
                'buyer' => $buyerB,
                'merchant' => $pedagang9,
                'lapak' => $lapakSembilan,
                'status' => 'dikonfirmasi',
                'items' => [
                    ['produk' => $pecelLele, 'jumlah' => 2],
                ],
            ],
            [
                'buyer' => $buyerC,
                'merchant' => $pedagang10,
                'lapak' => $lapakSepuluh,
                'status' => 'selesai',
                'items' => [
                    ['produk' => $gorengan, 'jumlah' => 3],
                ],
            ],
        ];

        foreach ($orders as $index => $data) {
            if (!$data['buyer'] || !$data['merchant'] || !$data['lapak']) {
                continue;
            }

            $totalHarga = collect($data['items'])->sum(function ($item) {
                return ($item['produk']?->harga ?? 0) * $item['jumlah'];
            });

            $order = Order::updateOrCreate(
                [
                    'pembeli_id' => $data['buyer']->user_id,
                    'user_id' => $data['merchant']->user_id,
                    'lapak_id' => $data['lapak']->lapak_id,
                    'tanggal_order' => now()->toDateString(),
                    'status' => $data['status'],
                    'catatan_pembeli' => 'Data dummy order #' . ($index + 1),
                ],
                [
                    'total_harga' => $totalHarga,
                    'alasan_batal' => null,
                    'waktu_ambil' => now()->addMinutes(30),
                ]
            );

            foreach ($data['items'] as $item) {
                if (!$item['produk']) {
                    continue;
                }

                OrderItem::updateOrCreate(
                    [
                        'order_id' => $order->order_id,
                        'produk_id' => $item['produk']->produk_id,
                    ],
                    [
                        'nama_produk' => $item['produk']->nama_produk,
                        'harga_satuan' => $item['produk']->harga,
                        'jumlah' => $item['jumlah'],
                        'subtotal' => $item['produk']->harga * $item['jumlah'],
                        'catatan' => null,
                    ]
                );
            }
        }
    }
}