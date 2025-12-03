<?php

namespace Database\Factories;

use App\Models\karyawan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\karyawan>
 */
class KaryawanFactory extends Factory
{

    protected $model = karyawan::class;

    public function definition(): array
    {
        return [
            'nama' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'jabatan' => $this->faker->randomElement(['Manager', 'Karyawan', 'Admin HR', 'Kepala Gudang', 'Teknisi']),
            'status' => $this->faker->randomElement(['aktif', 'nonaktif']),
        ];
    }
}
