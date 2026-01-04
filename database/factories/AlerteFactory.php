<?php

namespace Database\Factories;

use App\Models\Alerte;
use Illuminate\Database\Eloquent\Factories\Factory;

class AlerteFactory extends Factory
{
    protected $model = Alerte::class;

    public function definition()
    {
        $types = ['retard','performance','financier','conformite','risque_strategique'];
        $statuts = ['detectee','notifiee','analyse','traitee','escaladee','cloturee'];

        return [
            'code' => strtoupper($this->faker->unique()->bothify('ALT-###-????')),
            'titre' => $this->faker->sentence,
            'description' => $this->faker->paragraph,
            'type' => $this->faker->randomElement($types),
            'niveau_criticite' => $this->faker->randomElement(['faible','moyen','eleve','critique']),
            'statut' => $this->faker->randomElement($statuts),
            'detection_automatique' => true,
            'date_detection' => now()->subDays(rand(0, 30)),
            'niveau_escalade' => 0,
            'metadata' => [],
        ];
    }
}
