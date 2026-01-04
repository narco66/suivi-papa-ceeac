<?php

namespace Database\Seeders;

use App\Models\ActionPrioritaire;
use App\Models\Alerte;
use App\Models\Activite;
use Illuminate\Database\Seeder;

class AlerteSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('[AlerteSeeder] Génération d\'alertes critiques.');

        $this->createForActions();
        $this->createForActivities();
    }

    protected function createForActions(): void
    {
        $actions = ActionPrioritaire::inRandomOrder()->take(SeedConfig::ALERTES_CRITIQUES)->get();

        foreach ($actions as $action) {
            Alerte::factory()->create([
                'rattachable_type' => ActionPrioritaire::class,
                'rattachable_id' => $action->id,
                'type' => 'retard',
                'niveau_criticite' => 'critique',
                'responsable_traitement_id' => $action->responsable_id,
                'statut' => 'detectee',
                'commentaire' => 'Retard critique signalé automatiquement.',
            ]);
        }
    }

    protected function createForActivities(): void
    {
        $activites = Activite::where('statut', 'en_retard')->get();

        foreach ($activites as $activite) {
            Alerte::factory()->create([
                'rattachable_type' => Activite::class,
                'rattachable_id' => $activite->id,
                'type' => 'performance',
                'niveau_criticite' => 'eleve',
                'responsable_traitement_id' => $activite->responsable_operationnel_id,
                'statut' => 'analyse',
                'commentaire' => 'Écart de planning > 30 jours.',
            ]);
        }
    }
}
