<?php

namespace Database\Seeders;

use App\Models\Lapak;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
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

        $produks = [
            [
                'user' => $pedagang1,
                'lapak' => $lapakSatu,
                'nama_produk' => 'Sate Ayam Komplet',
                'deskripsi' => 'Sate ayam dengan lontong dan bumbu kacang.',
                'harga' => 18000,
                'stok' => 30,
                'satuan' => 'porsi',
                'kategori' => 'makanan',
            ],
            [
                'user' => $pedagang1,
                'lapak' => $lapakSatu,
                'nama_produk' => 'Es Teh Manis',
                'deskripsi' => 'Minuman segar untuk pendamping makan.',
                'harga' => 5000,
                'stok' => 50,
                'satuan' => 'gelas',
                'kategori' => 'minuman',
            ],
            [
                'user' => $pedagang2,
                'lapak' => $lapakDua,
                'nama_produk' => 'Bubur Ayam',
                'deskripsi' => 'Bubur hangat dengan topping lengkap.',
                'harga' => 15000,
                'stok' => 25,
                'satuan' => 'porsi',
                'kategori' => 'makanan',
            ],
            [
                'user' => $pedagang2,
                'lapak' => $lapakDua,
                'nama_produk' => 'Teh Hangat',
                'deskripsi' => 'Teh hangat manis.',
                'harga' => 4000,
                'stok' => 40,
                'satuan' => 'gelas',
                'kategori' => 'minuman',
            ],
            [
                'user' => $pedagang3,
                'lapak' => $lapakTiga,
                'nama_produk' => 'Kopi Susu',
                'deskripsi' => 'Kopi susu racikan harian.',
                'harga' => 12000,
                'stok' => 35,
                'satuan' => 'gelas',
                'kategori' => 'minuman',
            ],
            [
                'user' => $pedagang3,
                'lapak' => $lapakTiga,
                'nama_produk' => 'Roti Bakar Coklat',
                'deskripsi' => 'Roti bakar isi coklat dan keju.',
                'harga' => 14000,
                'stok' => 20,
                'satuan' => 'porsi',
                'kategori' => 'snack',
            ],
            [
                'user' => $pedagang4,
                'lapak' => $lapakEmpat,
                'nama_produk' => 'Soto Ayam Komplit',
                'deskripsi' => 'Soto ayam hangat dengan telur dan koya.',
                'harga' => 17000,
                'stok' => 28,
                'satuan' => 'porsi',
                'kategori' => 'makanan',
            ],
            [
                'user' => $pedagang5,
                'lapak' => $lapakLima,
                'nama_produk' => 'Mie Ayam Bakso',
                'deskripsi' => 'Mie ayam dengan topping bakso.',
                'harga' => 16000,
                'stok' => 22,
                'satuan' => 'porsi',
                'kategori' => 'makanan',
            ],
            [
                'user' => $pedagang6,
                'lapak' => $lapakEnam,
                'nama_produk' => 'Bakso Urat',
                'deskripsi' => 'Bakso urat isi penuh dengan kuah panas.',
                'harga' => 18000,
                'stok' => 26,
                'satuan' => 'porsi',
                'kategori' => 'makanan',
            ],
            [
                'user' => $pedagang7,
                'lapak' => $lapakTujuh,
                'nama_produk' => 'Nasi Uduk Komplit',
                'deskripsi' => 'Nasi uduk dengan lauk komplit.',
                'harga' => 15000,
                'stok' => 24,
                'satuan' => 'porsi',
                'kategori' => 'makanan',
            ],
            [
                'user' => $pedagang8,
                'lapak' => $lapakDelapan,
                'nama_produk' => 'Martabak Manis Coklat Keju',
                'deskripsi' => 'Martabak manis tebal dan lembut.',
                'harga' => 30000,
                'stok' => 12,
                'satuan' => 'porsi',
                'kategori' => 'snack',
            ],
            [
                'user' => $pedagang9,
                'lapak' => $lapakSembilan,
                'nama_produk' => 'Pecel Lele Sambal Mantap',
                'deskripsi' => 'Pecel lele dengan sambal pedas.',
                'harga' => 20000,
                'stok' => 18,
                'satuan' => 'porsi',
                'kategori' => 'makanan',
            ],
            [
                'user' => $pedagang10,
                'lapak' => $lapakSepuluh,
                'nama_produk' => 'Paket Gorengan Mix',
                'deskripsi' => 'Paket gorengan isi campur.',
                'harga' => 10000,
                'stok' => 40,
                'satuan' => 'paket',
                'kategori' => 'snack',
            ],
        ];

        foreach ($produks as $data) {
            if (!$data['user'] || !$data['lapak']) {
                continue;
            }

            Produk::updateOrCreate(
                ['nama_produk' => $data['nama_produk']],
                [
                    'user_id' => $data['user']->user_id,
                    'lapak_id' => $data['lapak']->lapak_id,
                    'deskripsi' => $data['deskripsi'],
                    'harga' => $data['harga'],
                    'stok' => $data['stok'],
                    'satuan' => $data['satuan'],
                    'foto_produk' => null,
                    'kategori' => $data['kategori'],
                    'is_available' => true,
                ]
            );
        }
    }
}