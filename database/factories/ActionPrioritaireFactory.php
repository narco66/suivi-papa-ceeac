<?php

namespace Database\Factories;

use App\Models\ActionPrioritaire;
use App\Models\AxeStrategique;
use App\Models\Structure;
use Illuminate\Database\Eloquent\Factories\Factory;

class ActionPrioritaireFactory extends Factory
{
    protected $model = ActionPrioritaire::class;

    public function definition()
    {
        return [
            'code' => strtoupper($this->faker->unique()->bothify('AP-2025-###')),
            'axe_strategique_id' => AxeStrategique::factory(),
            'structure_id' => Structure::factory()->state(['type' => 'departement']),
            'intitule' => $this->faker->sentence(5),
            'description' => $this->faker->paragraph,
            'responsable_id' => null,
            'priorite' => $this->faker->randomElement(['elevee', 'moyenne', 'faible']),
            'date_debut_prevu' => now()->subMonths(rand(1,6)),
            'date_fin_prevu' => now()->addMonths(rand(3,12)),
            'statut' => $this->faker->randomElement(['brouillon','validee','en_cours','achevee','suspendue','annulee']),
            'ordre' => $this->faker->numberBetween(1, 20),
        ];
    }
}
