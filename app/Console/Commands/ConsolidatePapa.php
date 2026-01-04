<?php

namespace App\Console\Commands;

use App\Models\Papa;
use App\Services\ConsolidationService;
use Illuminate\Console\Command;

class ConsolidatePapa extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'papa:consolidate 
                            {papa : ID ou année du PAPA à consolider}
                            {--type=all : Type de consolidation (all|physical|financial)}
                            {--force : Forcer la consolidation même si déjà consolidé}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Consolide un PAPA (avancement physique et/ou financier)';

    /**
     * Execute the console command.
     */
    public function handle(ConsolidationService $consolidationService): int
    {
        $papaId = $this->argument('papa');
        $type = $this->option('type');
        $force = $this->option('force');

        // Chercher le PAPA par ID ou année
        $papa = is_numeric($papaId) 
            ? Papa::find($papaId)
            : Papa::where('annee', $papaId)->first();

        if (!$papa) {
            $this->error("PAPA non trouvé (ID ou année : {$papaId})");
            return Command::FAILURE;
        }

        $this->info("Consolidation du PAPA : {$papa->intitule} ({$papa->annee} - v{$papa->version})");
        $this->newLine();

        $startTime = microtime(true);

        try {
            switch ($type) {
                case 'physical':
                    $this->info('Consolidation physique...');
                    $avancement = $consolidationService->consoliderAvancement($papa);
                    $this->info("Avancement physique consolidé : {$avancement}%");
                    break;

                case 'financial':
                    $this->info('Consolidation financière...');
                    $finances = $consolidationService->consoliderFinances($papa);
                    $this->info("Taux d'exécution financière : {$finances['taux_execution']}%");
                    $this->info("Coût total estimé : " . number_format($finances['cout_estime'], 0, ',', ' ') . " FCFA");
                    $this->info("Montant réalisé : " . number_format($finances['montant_realise'], 0, ',', ' ') . " FCFA");
                    break;

                case 'all':
                default:
                    $this->info('Consolidation complète (physique + financière)...');
                    $resultat = $consolidationService->consoliderPapaComplet($papa);
                    $this->info("Avancement physique : {$resultat['avancement_physique']}%");
                    $this->info("Taux d'exécution financière : {$resultat['finances']['taux_execution']}%");
                    $this->info("Coût total estimé : " . number_format($resultat['finances']['cout_estime'], 0, ',', ' ') . " FCFA");
                    break;
            }

            $duration = round(microtime(true) - $startTime, 2);
            $this->newLine();
            $this->info("✅ Consolidation terminée en {$duration}s");

            // Rafraîchir le modèle pour afficher les valeurs consolidées
            $papa->refresh();

            // Afficher un résumé
            $papa->load('objectifsGlobaux.axesStrategiques');
            $avgAvancement = $papa->objectifsGlobaux->avg('avancement_physique') ?? 0;
            $nbAxes = $papa->objectifsGlobaux->sum(fn($og) => $og->axesStrategiques->count());
            
            $this->newLine();
            $this->table(
                ['Élément', 'Valeur'],
                [
                    ['Statut', $papa->statut],
                    ['Avancement physique', number_format($avgAvancement, 2) . '%'],
                    ['Objectifs globaux', $papa->objectifsGlobaux->count()],
                    ['Axes stratégiques', $nbAxes],
                ]
            );

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error("Erreur lors de la consolidation : " . $e->getMessage());
            $this->error($e->getTraceAsString());
            return Command::FAILURE;
        }
    }
}
