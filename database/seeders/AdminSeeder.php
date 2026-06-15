<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Membuat akun admin default untuk pertama kali
     */
    public function run(): void
    {
        // Cek apakah admin sudah ada
        $adminExists = User::where('role', 'admin')->exists();

        if (!$adminExists) {
            User::create([
                'name' => 'Super Admin',
                'email' => 'admin@pklsubuhberkah.com',
                'password' => Hash::make('admin123'), // Password: admin123
                'alamat' => 'Kantor PKL Subuh Berkah',
                'no_telp' => '081234567890',
                'role' => 'admin',
                'status' => 'approve',
            ]);

            $this->command->info('✅ Admin account created successfully!');
            $this->command->info('📧 Email: admin@pklsubuhberkah.com');
            $this->command->info('🔑 Password: admin123');
        } else {
            $this->command->warn('⚠️  Admin account already exists. Skipping...');
        }
    }
}
