<?php

namespace Database\Factories;

use App\Models\Activite;
use App\Models\ActionPrioritaire;
use App\Models\Structure;
use Illuminate\Database\Eloquent\Factories\Factory;

class ActiviteFactory extends Factory
{
    protected $model = Activite::class;

    public function definition()
    {
        $cost = $this->faker->numberBetween(1_000_000, 40_000_000);
        $engaged = $this->faker->numberBetween(0, $cost);
        $realized = $this->faker->numberBetween(0, $engaged);

        return [
            'action_prioritaire_id' => ActionPrioritaire::factory(),
            'direction_id' => Structure::factory()->state(['type' => 'direction']),
            'intitule' => $this->faker->sentence(6),
            'description' => $this->faker->paragraph,
            'responsable_operationnel_id' => null,
            'date_debut_prevu' => now()->subWeeks(rand(1,8)),
            'date_fin_prevu' => now()->addWeeks(rand(4,12)),
            'duree_estimee_jours' => $this->faker->numberBetween(30, 180),
            'priorite' => $this->faker->randomElement(['elevee', 'moyenne', 'faible']),
            'statut' => $this->faker->randomElement(['non_demarree','en_cours','en_retard','achevee','suspendue','annulee']),
            'cout_estime_total' => $cost,
            'devise' => $this->faker->randomElement(['XAF','USD']),
            'code' => strtoupper($this->faker->unique()->bothify('ACT-###-??')),
            'source_financement' => $this->faker->randomElement(['budget_communautaire','partenaire','financement_mixte','autre']),
            'exercice_budgetaire' => now()->year,
            'budget_personnel' => round($cost * 0.3, 2),
            'budget_fonctionnement' => round($cost * 0.25, 2),
            'budget_investissement' => round($cost * 0.2, 2),
            'budget_prestations' => round($cost * 0.15, 2),
            'montant_engage' => $engaged,
            'montant_realise' => $realized,
            'taux_execution_financiere' => $cost ? round($realized / $cost * 100, 2) : 0,
            'avancement_physique' => $this->faker->numberBetween(0, 100),
            'preuve_requise' => true,
            'preuve_validee' => $realized > 0,
        ];
    }
}
