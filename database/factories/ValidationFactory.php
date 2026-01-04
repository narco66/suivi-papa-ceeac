<?php

namespace Database\Factories;

use App\Models\Validation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ValidationFactory extends Factory
{
    protected $model = Validation::class;

    public function definition()
    {
        return [
            'validateur_id' => User::factory(),
            'niveau_validation' => $this->faker->randomElement(['operationnel','sectoriel','administratif','strategique','collegial']),
            'decision' => $this->faker->randomElement(['valide','rejete','a_completer']),
            'commentaire' => $this->faker->sentence,
            'ordre' => $this->faker->numberBetween(1, 10),
            'requis' => $this->faker->boolean(90),
            'metadata' => [],
        ];
    }
}
