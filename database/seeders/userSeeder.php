<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Pedagang Sate Ayam',
                'email' => 'pedagang1@example.com',
                'password' => Hash::make('password123'),
                'alamat' => 'Jl. Pasar Subuh No. 1',
                'no_telp' => '081200000001',
                'role' => 'user',
                'status' => 'approve',
            ],
            [
                'name' => 'Pedagang Bubur',
                'email' => 'pedagang2@example.com',
                'password' => Hash::make('password123'),
                'alamat' => 'Jl. Pasar Subuh No. 2',
                'no_telp' => '081200000002',
                'role' => 'user',
                'status' => 'approve',
            ],
            [
                'name' => 'Pedagang Kopi',
                'email' => 'pedagang3@example.com',
                'password' => Hash::make('password123'),
                'alamat' => 'Jl. Pasar Subuh No. 3',
                'no_telp' => '081200000003',
                'role' => 'user',
                'status' => 'approve',
            ],
            [
                'name' => 'Pedagang Soto',
                'email' => 'pedagang4@example.com',
                'password' => Hash::make('password123'),
                'alamat' => 'Jl. Pasar Subuh No. 4',
                'no_telp' => '081200000004',
                'role' => 'user',
                'status' => 'approve',
            ],
            [
                'name' => 'Pedagang Mie Ayam',
                'email' => 'pedagang5@example.com',
                'password' => Hash::make('password123'),
                'alamat' => 'Jl. Pasar Subuh No. 5',
                'no_telp' => '081200000005',
                'role' => 'user',
                'status' => 'approve',
            ],
            [
                'name' => 'Pedagang Bakso',
                'email' => 'pedagang6@example.com',
                'password' => Hash::make('password123'),
                'alamat' => 'Jl. Pasar Subuh No. 6',
                'no_telp' => '081200000006',
                'role' => 'user',
                'status' => 'approve',
            ],
            [
                'name' => 'Pedagang Nasi Uduk',
                'email' => 'pedagang7@example.com',
                'password' => Hash::make('password123'),
                'alamat' => 'Jl. Pasar Subuh No. 7',
                'no_telp' => '081200000007',
                'role' => 'user',
                'status' => 'approve',
            ],
            [
                'name' => 'Pedagang Martabak',
                'email' => 'pedagang8@example.com',
                'password' => Hash::make('password123'),
                'alamat' => 'Jl. Pasar Subuh No. 8',
                'no_telp' => '081200000008',
                'role' => 'user',
                'status' => 'approve',
            ],
            [
                'name' => 'Pedagang Pecel',
                'email' => 'pedagang9@example.com',
                'password' => Hash::make('password123'),
                'alamat' => 'Jl. Pasar Subuh No. 9',
                'no_telp' => '081200000009',
                'role' => 'user',
                'status' => 'approve',
            ],
            [
                'name' => 'Pedagang Gorengan',
                'email' => 'pedagang10@example.com',
                'password' => Hash::make('password123'),
                'alamat' => 'Jl. Pasar Subuh No. 10',
                'no_telp' => '081200000010',
                'role' => 'user',
                'status' => 'approve',
            ],
            [
                'name' => 'Pembeli Demo',
                'email' => 'pembeli1@example.com',
                'password' => Hash::make('password123'),
                'alamat' => 'Jl. Pembeli Demo No. 1',
                'no_telp' => '081200000010',
                'role' => 'user',
                'status' => 'approve',
            ],
            [
                'name' => 'Pembeli Tes',
                'email' => 'pembeli2@example.com',
                'password' => Hash::make('password123'),
                'alamat' => 'Jl. Pembeli Demo No. 2',
                'no_telp' => '081200000011',
                'role' => 'user',
                'status' => 'approve',
            ],
            [
                'name' => 'Pembeli Siang',
                'email' => 'pembeli3@example.com',
                'password' => Hash::make('password123'),
                'alamat' => 'Jl. Pembeli Demo No. 3',
                'no_telp' => '081200000012',
                'role' => 'user',
                'status' => 'approve',
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                array_merge($userData, [
                    'email_verified_at' => now(),
                    'remember_token' => null,
                ])
            );
        }
    }
}