<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Lapak;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RombongSeeder extends Seeder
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
        $lapakAsliKopi = Lapak::where('nama_lapak', 'Space 1')->first();
        $lapakAsliBakso = Lapak::where('nama_lapak', 'Space 4')->first();
        $lapakAsliPecelLele = Lapak::where('nama_lapak', 'Space 2')->first();

        $rombongs = [
            [
                'email' => 'pedagang1@example.com',
                'nama_jualan' => 'Sate Ayam Pak Budi',
                'lapak' => $lapakSatu,
                'foto_rombong' => 'img/no-image.png',
                'jenis' => 'tetap',
                'urutan' => 1,
            ],
            [
                'email' => 'pedagang2@example.com',
                'nama_jualan' => 'Bubur Pagi Ibu Rina',
                'lapak' => $lapakDua,
                'foto_rombong' => 'img/no-image.png',
                'jenis' => 'tetap',
                'urutan' => 1,
            ],
            [
                'email' => 'pedagang3@example.com',
                'nama_jualan' => 'Kopi Subuh Bang Dedi',
                'lapak' => $lapakTiga,
                'lapak_asli' => $lapakAsliKopi,
                'foto_rombong' => 'img/no-image.png',
                'jenis' => 'sementara',
                'urutan' => 1,
            ],
            [
                'email' => 'pedagang4@example.com',
                'nama_jualan' => 'Soto Hangat Bu Sari',
                'lapak' => $lapakEmpat,
                'foto_rombong' => 'img/no-image.png',
                'jenis' => 'tetap',
                'urutan' => 1,
            ],
            [
                'email' => 'pedagang5@example.com',
                'nama_jualan' => 'Mie Ayam Pak Seno',
                'lapak' => $lapakLima,
                'foto_rombong' => 'img/no-image.png',
                'jenis' => 'tetap',
                'urutan' => 1,
            ],
            [
                'email' => 'pedagang6@example.com',
                'nama_jualan' => 'Bakso Malam Mas Rian',
                'lapak' => $lapakEnam,
                'lapak_asli' => $lapakAsliBakso,
                'foto_rombong' => 'img/no-image.png',
                'jenis' => 'sementara',
                'urutan' => 1,
            ],
            [
                'email' => 'pedagang7@example.com',
                'nama_jualan' => 'Nasi Uduk Ibu Lilis',
                'lapak' => $lapakTujuh,
                'foto_rombong' => 'img/no-image.png',
                'jenis' => 'tetap',
                'urutan' => 1,
            ],
            [
                'email' => 'pedagang8@example.com',
                'nama_jualan' => 'Martabak Manis Kak Deni',
                'lapak' => $lapakDelapan,
                'foto_rombong' => 'img/no-image.png',
                'jenis' => 'tetap',
                'urutan' => 1,
            ],
            [
                'email' => 'pedagang9@example.com',
                'nama_jualan' => 'Pecel Lele Pak Tono',
                'lapak' => $lapakSembilan,
                'lapak_asli' => $lapakAsliPecelLele,
                'foto_rombong' => 'img/no-image.png',
                'jenis' => 'sementara',
                'urutan' => 1,
            ],
            [
                'email' => 'pedagang10@example.com',
                'nama_jualan' => 'Gorengan Anugerah',
                'lapak' => $lapakSepuluh,
                'foto_rombong' => 'img/no-image.png',
                'jenis' => 'tetap',
                'urutan' => 1,
            ],
        ];

        foreach ($rombongs as $data) {
            $user = User::where('email', $data['email'])->first();

            if (!$user) {
                continue;
            }

            DB::table('rombongs')->updateOrInsert(
                ['user_id' => $user->user_id],
                [
                    'lapak_id' => $data['lapak']?->lapak_id,
                    'lapak_asli_id' => $data['lapak_asli']?->lapak_id ?? $data['lapak']?->lapak_id,
                    'nama_jualan' => $data['nama_jualan'],
                    'foto_rombong' => $data['foto_rombong'],
                    'foto_tetangga_kanan' => null,
                    'foto_tetangga_kiri' => null,
                    'latitude' => null,
                    'longitude' => null,
                    'jenis' => $data['jenis'],
                    'urutan' => $data['urutan'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}