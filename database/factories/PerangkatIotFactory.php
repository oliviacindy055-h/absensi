<?php

namespace Database\Factories;

use App\Models\prangkat_iot;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PerangkatIotFactory extends Factory
{
    protected $model = prangkat_iot::class;

    public function definition(): array
    {
        return [
            'nama' => $this->faker->words(3, true) . ' Access Point',
            'lokasi' => $this->faker->address(),
            'device_id' => 'DEVICE-' . strtoupper(Str::random(8)), // Unique ID acak
            'api_key' => 'API-' . strtoupper(Str::random(15)), // Unique API Key acak
            'last_online' => $this->faker->dateTimeBetween('-1 week', 'now'),
            'is_active' => $this->faker->boolean(80),
        ];
    }
}
