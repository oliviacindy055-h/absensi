<?php

namespace Database\Factories;

use App\Models\absensi;
use App\Models\Karyawan;
use App\Models\prangkat_iot;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\absensi>
 */
class AbsensiFactory extends Factory
{
    /**
     * Nama Model yang terkait dengan Factory.
     *
     * @var string
     */
    protected $model = absensi::class;

    /**
     * Tentukan status default untuk factory ini.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Mendapatkan waktu acak dalam 30 hari terakhir
        $checkInTime = $this->faker->dateTimeBetween('-30 days', 'now')->setTime($this->faker->numberBetween(7, 9), $this->faker->numberBetween(0, 59));

        // Asumsi jam keluar selalu 8 jam setelah jam masuk
        $checkOutTime = (clone $checkInTime)->modify('+8 hours');

        return [
            // Karyawan ID: Pastikan karyawan sudah ada
            'karyawan_id' => Karyawan::factory(),

            // UID Kartu: Dummy, bisa diganti dengan UID dari Kartu RFID yang terhubung
            'uid_kartu' => $this->faker->shuffleString('A1B2C3D4'),

            // Waktu Absensi
            'jam_masuk' => $checkInTime,
            'jam_istirahat' => $checkInTime,
            'jam_istirahat_masuk' => $checkInTime,
            'jam_keluar' => $checkOutTime,

            // Perangkat ID: Pastikan perangkat sudah ada
            'perangkat_id' => prangkat_iot::factory(),

            'jenis' => $this->faker->randomElement(['in', 'out']),
        ];
    }
}
