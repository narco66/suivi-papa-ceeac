<?php

namespace Database\Factories;

use App\Models\Activite;
use App\Models\Tache;
use Illuminate\Database\Eloquent\Factories\Factory;

class TacheFactory extends Factory
{
    protected $model = Tache::class;

    public function definition()
    {
        return [
            'code' => strtoupper($this->faker->unique()->bothify('T-###-??')),
            'activite_id' => Activite::factory(),
            'tache_parent_id' => null,
            'intitule' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph,
            'responsable_id' => null,
            'direction_id' => null,
            'date_debut_prevu' => now()->subDays(rand(0, 15)),
            'date_fin_prevu' => now()->addDays(rand(5, 60)),
            'duree_estimee_jours' => $this->faker->numberBetween(5, 60),
            'priorite' => $this->faker->randomElement(['basse','moyenne','elevee']),
            'statut' => $this->faker->randomElement(['non_demarree','en_cours','suspendue','achevee','annulee']),
            'avancement' => $this->faker->numberBetween(0, 100),
            'ordre' => $this->faker->numberBetween(1, 20),
        ];
    }
}
