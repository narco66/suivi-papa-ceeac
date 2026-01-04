<?php

namespace Database\Factories;

use App\Models\AxeStrategique;
use App\Models\ObjectifGlobal;
use App\Models\Structure;
use Illuminate\Database\Eloquent\Factories\Factory;

class AxeStrategiqueFactory extends Factory
{
    protected $model = AxeStrategique::class;

    public function definition()
    {
        return [
            'objectif_global_id' => ObjectifGlobal::factory(),
            'structure_id' => Structure::factory()->state(function () {
                return ['type' => 'departement'];
            }),
            'code' => strtoupper($this->faker->unique()->bothify('AS-2025-###')),
            'intitule' => $this->faker->sentence(6),
            'description' => $this->faker->paragraph,
            'responsable_id' => null,
            'priorite' => $this->faker->randomElement(['elevee', 'moyenne', 'faible']),
            'statut' => $this->faker->randomElement(['brouillon', 'valide', 'verrouille', 'archive']),
            'ordre' => $this->faker->numberBetween(1, 10),
        ];
    }
}
