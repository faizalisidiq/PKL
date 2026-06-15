<?php
// database/seeders/LapakSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LapakSeeder extends Seeder
{
 
    public function run(): void
    {
        $lapakNames = [
            'Space 1',
            'Space 2',
            'Space 3',
            'Space 4',
            'Space 5',
            'Space 6',
            'Space 7',
            'Space 8',
            'Space 9',
            'Space 10',
        ];

        $existingLapaks = DB::table('lapaks')
            ->orderBy('lapak_id')
            ->get();

        foreach ($lapakNames as $index => $namaLapak) {
            $existingLapak = $existingLapaks[$index] ?? null;

            if ($existingLapak) {
                DB::table('lapaks')
                    ->where('lapak_id', $existingLapak->lapak_id)
                    ->update([
                        'nama_lapak' => $namaLapak,
                        'updated_at' => Carbon::now(),
                    ]);
            } else {
                DB::table('lapaks')->insert([
                    'nama_lapak' => $namaLapak,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }
        }

        if ($this->command) {
            $this->command->info('Data lapak dummy berhasil ditambahkan.');
            $this->command->info('Jumlah data: ' . count($lapakNames));
        }
    }
}