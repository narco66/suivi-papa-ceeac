<?php

namespace App\Services;

use App\Models\Activite;
use App\Models\ActionPrioritaire;
use App\Models\AxeStrategique;
use App\Models\ObjectifGlobal;
use App\Models\Papa;
use App\Models\Tache;
use Illuminate\Support\Facades\DB;

/**
 * Service de consolidation de l'avancement physique
 * 
 * Calcule automatiquement l'avancement du bas vers le haut :
 * Tâches → Activités → Actions → Axes → Objectifs → PAPA
 * 
 * Selon Section 9 du cahier des charges
 */
class AvancementService
{
    /**
     * Mode de calcul de consolidation
     * - 'moyenne': moyenne simple
     * - 'duree': pondération par durée
     * - 'poids': pondération par poids fonctionnel
     * - 'cout': pondération par coût (si activé)
     */
    protected string $modeCalcul = 'moyenne';

    public function __construct(?string $modeCalcul = null)
    {
        if ($modeCalcul) {
            $this->modeCalcul = $modeCalcul;
        }
    }

    /**
     * Consolide l'avancement physique d'une Tâche depuis ses sous-tâches
     */
    public function consoliderTache(Tache $tache): float
    {
        $sousTaches = $tache->sousTaches()->where('statut', '!=', 'annulee')->get();

        if ($sousTaches->isEmpty()) {
            // Pas de sous-tâches, utiliser l'avancement direct de la tâche
            return (float) $tache->avancement;
        }

        // Calculer la moyenne pondérée des sous-tâches
        $totalPoids = 0;
        $totalAvancement = 0;

        foreach ($sousTaches as $sousTache) {
            $poids = $this->getPoidsTache($sousTache);
            $totalPoids += $poids;
            $totalAvancement += $sousTache->avancement * $poids;
        }

        $avancement = $totalPoids > 0 ? ($totalAvancement / $totalPoids) : 0;

        // Mettre à jour la tâche
        $tache->update(['avancement' => round($avancement, 2)]);

        return round($avancement, 2);
    }

    /**
     * Consolide l'avancement physique d'une Activité depuis ses Tâches
     */
    public function consoliderActivite(Activite $activite): float
    {
        $taches = $activite->taches()
            ->whereNull('tache_parent_id') // Seulement les tâches principales
            ->where('statut', '!=', 'annulee')
            ->get();

        if ($taches->isEmpty()) {
            return 0;
        }

        $totalPoids = 0;
        $totalAvancement = 0;

        foreach ($taches as $tache) {
            // Consolider d'abord la tâche si elle a des sous-tâches
            if ($tache->sousTaches()->exists()) {
                $this->consoliderTache($tache);
            }

            $poids = $this->getPoidsTache($tache);
            $totalPoids += $poids;
            $totalAvancement += $tache->avancement * $poids;
        }

        $avancement = $totalPoids > 0 ? ($totalAvancement / $totalPoids) : 0;

        // Déterminer le statut basé sur l'avancement
        $statut = $this->determinerStatutActivite($avancement, $activite);

        // Mettre à jour l'activité
        $activite->update([
            'avancement_physique' => round($avancement, 2),
            'statut' => $statut,
        ]);

        return round($avancement, 2);
    }

    /**
     * Consolide l'avancement physique d'une Action Prioritaire depuis ses Activités
     */
    public function consoliderActionPrioritaire(ActionPrioritaire $action): float
    {
        $activites = $action->activites()
            ->where('statut', '!=', 'annulee')
            ->get();

        if ($activites->isEmpty()) {
            return 0;
        }

        $totalPoids = 0;
        $totalAvancement = 0;

        foreach ($activites as $activite) {
            // Consolider d'abord l'activité
            $this->consoliderActivite($activite);

            $poids = $this->getPoidsActivite($activite);
            $totalPoids += $poids;
            $totalAvancement += $activite->avancement_physique * $poids;
        }

        $avancement = $totalPoids > 0 ? ($totalAvancement / $totalPoids) : 0;

        // Déterminer le statut
        $statut = $this->determinerStatutAction($avancement, $action);

        $action->update([
            'avancement_physique' => round($avancement, 2),
            'statut' => $statut,
        ]);

        return round($avancement, 2);
    }

    /**
     * Consolide l'avancement physique d'un Axe Stratégique depuis ses Actions
     */
    public function consoliderAxeStrategique(AxeStrategique $axe): float
    {
        $actions = $axe->actionsPrioritaires()
            ->where('statut', '!=', 'annulee')
            ->get();

        if ($actions->isEmpty()) {
            return 0;
        }

        $totalPoids = 0;
        $totalAvancement = 0;

        foreach ($actions as $action) {
            // Consolider d'abord l'action
            $this->consoliderActionPrioritaire($action);

            $poids = $this->getPoidsAction($action);
            $totalPoids += $poids;
            $totalAvancement += $action->avancement_physique * $poids;
        }

        $avancement = $totalPoids > 0 ? ($totalAvancement / $totalPoids) : 0;

        $axe->update(['avancement_physique' => round($avancement, 2)]);

        return round($avancement, 2);
    }

    /**
     * Consolide l'avancement physique d'un Objectif Global depuis ses Axes
     */
    public function consoliderObjectifGlobal(ObjectifGlobal $objectif): float
    {
        $axes = $objectif->axesStrategiques()->get();

        if ($axes->isEmpty()) {
            return 0;
        }

        $totalPoids = 0;
        $totalAvancement = 0;

        foreach ($axes as $axe) {
            // Consolider d'abord l'axe
            $this->consoliderAxeStrategique($axe);

            $poids = $this->getPoidsAxe($axe);
            $totalPoids += $poids;
            $totalAvancement += $axe->avancement_physique * $poids;
        }

        $avancement = $totalPoids > 0 ? ($totalAvancement / $totalPoids) : 0;

        $objectif->update(['avancement_physique' => round($avancement, 2)]);

        return round($avancement, 2);
    }

    /**
     * Consolide l'avancement physique d'un PAPA depuis ses Objectifs Globaux
     */
    public function consoliderPapa(Papa $papa): float
    {
        $objectifs = $papa->objectifsGlobaux()->get();

        if ($objectifs->isEmpty()) {
            return 0;
        }

        $totalPoids = 0;
        $totalAvancement = 0;

        foreach ($objectifs as $objectif) {
            // Consolider d'abord l'objectif
            $this->consoliderObjectifGlobal($objectif);

            $poids = 1; // Par défaut, poids égal pour les objectifs
            $totalPoids += $poids;
            $totalAvancement += $objectif->avancement_physique * $poids;
        }

        $avancement = $totalPoids > 0 ? ($totalAvancement / $totalPoids) : 0;

        // Le PAPA n'a pas de champ avancement_physique, on peut l'ajouter dans metadata
        $metadata = $papa->metadata ?? [];
        $metadata['avancement_physique'] = round($avancement, 2);
        $papa->update(['metadata' => $metadata]);

        return round($avancement, 2);
    }

    /**
     * Consolide tout un PAPA depuis le bas
     */
    public function consoliderPapaComplet(Papa $papa): void
    {
        DB::transaction(function () use ($papa) {
            $this->consoliderPapa($papa);
        });
    }

    /**
     * Calcule le poids d'une tâche selon le mode de calcul
     */
    protected function getPoidsTache(Tache $tache): float
    {
        return match ($this->modeCalcul) {
            'duree' => (float) ($tache->duree_estimee_jours ?? 1),
            'cout' => 1.0, // À implémenter si coût disponible au niveau tâche
            default => 1.0, // Moyenne simple
        };
    }

    /**
     * Calcule le poids d'une activité selon le mode de calcul
     */
    protected function getPoidsActivite(Activite $activite): float
    {
        return match ($this->modeCalcul) {
            'duree' => (float) ($activite->duree_estimee_jours ?? 1),
            'cout' => (float) ($activite->cout_estime_total ?? 1),
            default => 1.0, // Moyenne simple
        };
    }

    /**
     * Calcule le poids d'une action selon le mode de calcul
     */
    protected function getPoidsAction(ActionPrioritaire $action): float
    {
        return match ($this->modeCalcul) {
            'cout' => (float) ($action->cout_total_estime ?? 1),
            default => 1.0, // Moyenne simple ou durée non disponible à ce niveau
        };
    }

    /**
     * Calcule le poids d'un axe selon le mode de calcul
     */
    protected function getPoidsAxe(AxeStrategique $axe): float
    {
        return match ($this->modeCalcul) {
            'cout' => (float) ($axe->cout_total_estime ?? 1),
            default => 1.0, // Moyenne simple
        };
    }

    /**
     * Détermine le statut d'une activité basé sur l'avancement
     */
    protected function determinerStatutActivite(float $avancement, Activite $activite): string
    {
        if ($avancement >= 100) {
            return 'achevee';
        }

        if ($avancement > 0) {
            // Vérifier si en retard
            if ($activite->date_fin_prevu && now() > $activite->date_fin_prevu && $avancement < 100) {
                return 'en_retard';
            }
            return 'en_cours';
        }

        // Vérifier si la date de début prévue est passée
        if ($activite->date_debut_prevu && now() >= $activite->date_debut_prevu) {
            return 'en_cours'; // Doit démarrer
        }

        return 'non_demarree';
    }

    /**
     * Détermine le statut d'une action basé sur l'avancement
     */
    protected function determinerStatutAction(float $avancement, ActionPrioritaire $action): string
    {
        if ($avancement >= 100) {
            return 'achevee';
        }

        if ($avancement > 0) {
            if ($action->date_fin_prevu && now() > $action->date_fin_prevu && $avancement < 100) {
                return 'en_cours'; // Considéré comme en cours même si en retard
            }
            return 'en_cours';
        }

        return 'brouillon';
    }
}




