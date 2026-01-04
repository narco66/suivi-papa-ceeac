<?php

namespace Database\Seeders;

use App\Models\ActionPrioritaire;
use App\Models\Activite;
use App\Models\Kpi;
use Illuminate\Database\Seeder;

class KpiSeeder extends Seeder
{
    public function run(): void
    {
        $actions = ActionPrioritaire::all();

        foreach ($actions as $action) {
            $count = rand(2, 4);
            for ($i = 0; $i < $count; $i++) {
            Kpi::factory()->create([
                'rattachable_type' => ActionPrioritaire::class,
                'rattachable_id' => $action->id,
                'valeur_cible' => $this->fakerNumber(80, 120),
                'valeur_actuelle' => $this->fakerNumber(30, 110),
                'metadata' => ['tendance' => $this->randomTrend()],
            ]);
        }
        }

        $activites = Activite::all();
        foreach ($activites as $activite) {
            Kpi::factory()->create([
                'rattachable_type' => Activite::class,
                'rattachable_id' => $activite->id,
                'valeur_cible' => $this->fakerNumber(60, 100),
                'valeur_actuelle' => $this->fakerNumber(10, 90),
                'metadata' => ['tendance' => $this->randomTrend()],
            ]);
        }
    }

    private function fakerNumber(int $min, int $max): float
    {
        return (float) rand($min * 100, $max * 100) / 100;
    }

    private function randomTrend(): string
    {
        return collect(['↑', '↓', '→'])->random();
    }
}
