<?php

namespace App\Services;

use App\Models\Activite;
use App\Models\ActionPrioritaire;
use App\Models\AxeStrategique;
use App\Models\ObjectifGlobal;
use App\Models\Papa;
use Illuminate\Support\Facades\DB;

/**
 * Service de consolidation financière
 * 
 * Calcule automatiquement les montants et taux d'exécution financière
 * du bas vers le haut : Activités → Actions → Axes → Objectifs → PAPA
 * 
 * Selon Section 10 du cahier des charges
 */
class FinanceService
{
    /**
     * Consolide les finances d'une Activité
     * Calcule le taux d'exécution financière
     */
    public function consoliderActivite(Activite $activite): array
    {
        // Le coût total estimé est déjà dans l'activité
        $coutEstime = (float) ($activite->cout_estime_total ?? 0);
        $montantEngage = (float) ($activite->montant_engage ?? 0);
        $montantRealise = (float) ($activite->montant_realise ?? 0);

        // Calculer le taux d'exécution
        $tauxExecution = $coutEstime > 0 
            ? round(($montantRealise / $coutEstime) * 100, 2)
            : 0;

        // Calculer le reste à engager/realiser
        $resteEngager = max(0, $coutEstime - $montantEngage);
        $resteRealiser = max(0, $coutEstime - $montantRealise);

        $activite->update([
            'taux_execution_financiere' => $tauxExecution,
        ]);

        return [
            'cout_estime' => $coutEstime,
            'montant_engage' => $montantEngage,
            'montant_realise' => $montantRealise,
            'taux_execution' => $tauxExecution,
            'reste_engager' => $resteEngager,
            'reste_realiser' => $resteRealiser,
        ];
    }

    /**
     * Consolide les finances d'une Action Prioritaire depuis ses Activités
     */
    public function consoliderActionPrioritaire(ActionPrioritaire $action): array
    {
        $activites = $action->activites()
            ->where('statut', '!=', 'annulee')
            ->get();

        $coutTotal = 0;
        $montantEngage = 0;
        $montantRealise = 0;

        foreach ($activites as $activite) {
            // Consolider d'abord l'activité
            $this->consoliderActivite($activite);

            $coutTotal += (float) ($activite->cout_estime_total ?? 0);
            $montantEngage += (float) ($activite->montant_engage ?? 0);
            $montantRealise += (float) ($activite->montant_realise ?? 0);
        }

        $tauxExecution = $coutTotal > 0 
            ? round(($montantRealise / $coutTotal) * 100, 2)
            : 0;

        $action->update([
            'cout_total_estime' => round($coutTotal, 2),
            'budget_execute' => round($montantRealise, 2),
            'avancement_financier' => $tauxExecution,
        ]);

        return [
            'cout_estime' => $coutTotal,
            'montant_engage' => $montantEngage,
            'montant_realise' => $montantRealise,
            'taux_execution' => $tauxExecution,
        ];
    }

    /**
     * Consolide les finances d'un Axe Stratégique depuis ses Actions
     */
    public function consoliderAxeStrategique(AxeStrategique $axe): array
    {
        $actions = $axe->actionsPrioritaires()
            ->where('statut', '!=', 'annulee')
            ->get();

        $coutTotal = 0;
        $montantEngage = 0;
        $montantRealise = 0;

        foreach ($actions as $action) {
            // Consolider d'abord l'action
            $finances = $this->consoliderActionPrioritaire($action);

            $coutTotal += $finances['cout_estime'];
            $montantEngage += $finances['montant_engage'];
            $montantRealise += $finances['montant_realise'];
        }

        $tauxExecution = $coutTotal > 0 
            ? round(($montantRealise / $coutTotal) * 100, 2)
            : 0;

        $axe->update([
            'cout_total_estime' => round($coutTotal, 2),
            'budget_execute' => round($montantRealise, 2),
            'avancement_financier' => $tauxExecution,
        ]);

        return [
            'cout_estime' => $coutTotal,
            'montant_engage' => $montantEngage,
            'montant_realise' => $montantRealise,
            'taux_execution' => $tauxExecution,
        ];
    }

    /**
     * Consolide les finances d'un Objectif Global depuis ses Axes
     */
    public function consoliderObjectifGlobal(ObjectifGlobal $objectif): array
    {
        $axes = $objectif->axesStrategiques()->get();

        $coutTotal = 0;
        $montantEngage = 0;
        $montantRealise = 0;

        foreach ($axes as $axe) {
            // Consolider d'abord l'axe
            $finances = $this->consoliderAxeStrategique($axe);

            $coutTotal += $finances['cout_estime'];
            $montantEngage += $finances['montant_engage'];
            $montantRealise += $finances['montant_realise'];
        }

        $tauxExecution = $coutTotal > 0 
            ? round(($montantRealise / $coutTotal) * 100, 2)
            : 0;

        // L'objectif global n'a pas de champ cout_total, on peut utiliser metadata
        $metadata = $objectif->metadata ?? [];
        $metadata['cout_total_estime'] = round($coutTotal, 2);
        $metadata['budget_execute'] = round($montantRealise, 2);

        $objectif->update([
            'avancement_financier' => $tauxExecution,
            'metadata' => $metadata,
        ]);

        return [
            'cout_estime' => $coutTotal,
            'montant_engage' => $montantEngage,
            'montant_realise' => $montantRealise,
            'taux_execution' => $tauxExecution,
        ];
    }

    /**
     * Consolide les finances d'un PAPA depuis ses Objectifs Globaux
     */
    public function consoliderPapa(Papa $papa): array
    {
        $objectifs = $papa->objectifsGlobaux()->get();

        $coutTotal = 0;
        $montantEngage = 0;
        $montantRealise = 0;

        foreach ($objectifs as $objectif) {
            // Consolider d'abord l'objectif
            $finances = $this->consoliderObjectifGlobal($objectif);

            $coutTotal += $finances['cout_estime'];
            $montantEngage += $finances['montant_engage'];
            $montantRealise += $finances['montant_realise'];
        }

        $tauxExecution = $coutTotal > 0 
            ? round(($montantRealise / $coutTotal) * 100, 2)
            : 0;

        // Stocker dans metadata du PAPA
        $metadata = $papa->metadata ?? [];
        $metadata['cout_total_estime'] = round($coutTotal, 2);
        $metadata['budget_engage'] = round($montantEngage, 2);
        $metadata['budget_execute'] = round($montantRealise, 2);
        $metadata['taux_execution_financiere'] = $tauxExecution;

        $papa->update(['metadata' => $metadata]);

        return [
            'cout_estime' => $coutTotal,
            'montant_engage' => $montantEngage,
            'montant_realise' => $montantRealise,
            'taux_execution' => $tauxExecution,
        ];
    }

    /**
     * Consolide toutes les finances d'un PAPA complet
     */
    public function consoliderPapaComplet(Papa $papa): void
    {
        DB::transaction(function () use ($papa) {
            $this->consoliderPapa($papa);
        });
    }

    /**
     * Analyse les écarts financiers et génère des alertes si nécessaire
     */
    public function analyserEcarts(Activite $activite): array
    {
        $coutEstime = (float) ($activite->cout_estime_total ?? 0);
        $montantEngage = (float) ($activite->montant_engage ?? 0);
        $montantRealise = (float) ($activite->montant_realise ?? 0);

        $ecarts = [
            'depassement_budgetaire' => false,
            'sous_execution_anormale' => false,
            'ecart_engage_realise' => 0,
            'ecart_prev_realise' => 0,
        ];

        // Dépassement budgétaire (engagé > estimé)
        if ($coutEstime > 0 && $montantEngage > $coutEstime) {
            $ecarts['depassement_budgetaire'] = true;
            $ecarts['ecart_prev_realise'] = round($montantEngage - $coutEstime, 2);
        }

        // Sous-exécution anormale (réalisé très inférieur à engagé)
        if ($montantEngage > 0 && $montantRealise < ($montantEngage * 0.5)) {
            $ecarts['sous_execution_anormale'] = true;
        }

        // Écart entre engagé et réalisé
        $ecarts['ecart_engage_realise'] = round($montantEngage - $montantRealise, 2);

        // Écart entre prévu et réalisé
        $ecarts['ecart_prev_realise'] = round($coutEstime - $montantRealise, 2);

        return $ecarts;
    }

    /**
     * Consolide par structure (Direction, Département, etc.)
     */
    public function consoliderParStructure(int $structureId): array
    {
        $activites = Activite::where('direction_id', $structureId)
            ->where('statut', '!=', 'annulee')
            ->get();

        $coutTotal = 0;
        $montantEngage = 0;
        $montantRealise = 0;

        foreach ($activites as $activite) {
            $this->consoliderActivite($activite);
            $coutTotal += (float) ($activite->cout_estime_total ?? 0);
            $montantEngage += (float) ($activite->montant_engage ?? 0);
            $montantRealise += (float) ($activite->montant_realise ?? 0);
        }

        $tauxExecution = $coutTotal > 0 
            ? round(($montantRealise / $coutTotal) * 100, 2)
            : 0;

        return [
            'structure_id' => $structureId,
            'cout_estime' => round($coutTotal, 2),
            'montant_engage' => round($montantEngage, 2),
            'montant_realise' => round($montantRealise, 2),
            'taux_execution' => $tauxExecution,
        ];
    }
}




