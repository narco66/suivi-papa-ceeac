<?php

namespace Database\Factories;

use App\Models\ObjectifGlobal;
use App\Models\Papa;
use Illuminate\Database\Eloquent\Factories\Factory;

class ObjectifGlobalFactory extends Factory
{
    protected $model = ObjectifGlobal::class;

    public function definition()
    {
        return [
            'papa_id' => Papa::factory(),
            'code' => strtoupper($this->faker->unique()->bothify('OG-2025-###')),
            'intitule' => $this->faker->sentence(6),
            'description' => $this->faker->paragraph,
            'statut' => $this->faker->randomElement(['brouillon', 'valide', 'verrouille', 'archive']),
            'ordre' => $this->faker->numberBetween(1, 20),
        ];
    }
}
