<?php

namespace Database\Factories;

use App\Models\kartu_rfid;
use App\Models\karyawan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\kartu_rfid>
 */
class RifidCardFactory extends Factory
{

    protected $model = kartu_rfid::class;
    public function definition(): array
    {
        return [
            'uid' => strtoupper(Str::random(8)),
            'karyawan_id' => karyawan::factory(),
            'tanggal_register' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
