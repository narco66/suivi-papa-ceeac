<?php

namespace Database\Factories;

use App\Models\Kpi;
use App\Models\ActionPrioritaire;
use App\Models\Activite;
use App\Models\ObjectifGlobal;
use Illuminate\Database\Eloquent\Factories\Factory;

class KpiFactory extends Factory
{
    protected $model = Kpi::class;

    public function definition()
    {
        $types = ['quantitatif','qualitatif','binaire','financier','temporel'];
        $rattachables = [
            ObjectifGlobal::class,
            ActionPrioritaire::class,
            Activite::class,
        ];

        $type = $this->faker->randomElement($rattachables);

        return [
            'code' => strtoupper($this->faker->unique()->bothify('KPI-###-??')),
            'intitule' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph,
            'rattachable_type' => $type,
            'rattachable_id' => null,
            'type' => $this->faker->randomElement($types),
            'methode_calcul' => 'Automatique',
            'source_donnees' => 'Données consolidées',
            'periodicite_mesure' => $this->faker->randomElement(['mensuelle','trimestrielle','semestrielle','annuelle']),
            'valeur_cible' => $this->faker->randomFloat(2, 50, 100),
            'valeur_actuelle' => $this->faker->randomFloat(2, 0, 120),
            'valeur_baseline' => $this->faker->randomFloat(2, 0, 50),
            'responsable_suivi_id' => null,
            'statut' => 'actif',
            'calcul_automatique' => true,
            'valeurs_historiques' => [],
            'metadata' => [],
        ];
    }
}
