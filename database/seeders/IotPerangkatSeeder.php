<?php

namespace Database\Seeders;

use App\Models\prangkat_iot;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class IotPerangkatSeeder extends Seeder
{
    /**
     * Jalankan seed database.
     */
    public function run(): void
    {
        // 1. Perangkat IoT Utama (Wajib untuk API Endpoint)
        prangkat_iot::create([
            'nama' => 'Pintu Masuk Utama',
            'api_key' => 'KEY-ABSENSI-UTAMA-2025',
            'device_id' => 'DOOR-MAIN-001',
            'is_active' => true,
            'lokasi' => 'Lantai 1',
        ]);

        // 2. Akun Admin Filament Pertama
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admins@gmail.com',
            'password' => Hash::make('admins1234'),
        ]);

        $this->command->info('✅ Data Kritis (IoT Key & Admin) telah dibuat.');
        $this->command->warn('Semua data Karyawan dan Kartu lainnya didaftarkan melalui Filament.');
    }
}
