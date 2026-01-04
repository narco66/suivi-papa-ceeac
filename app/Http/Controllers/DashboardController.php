<?php

namespace App\Http\Controllers;

use App\Models\Papa;
use App\Models\ObjectifGlobal;
use App\Models\AxeStrategique;
use App\Models\ActionPrioritaire;
use App\Models\Activite;
use App\Models\Tache;
use App\Models\Kpi;
use App\Models\Preuve;
use App\Models\Alerte;
use App\Models\Validation;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Tableau de bord principal (général)
     */
    public function index(): View
    {
        $user = auth()->user();
        
        // Statistiques générales
        $stats = [
            'papas' => Papa::count(),
            'papas_actifs' => Papa::where('statut', '!=', 'archive')->count(),
            'objectifs_globaux' => ObjectifGlobal::count(),
            'axes_strategiques' => AxeStrategique::count(),
            'actions_prioritaires' => ActionPrioritaire::count(),
            'activites' => Activite::count(),
            'taches' => Tache::count(),
            'kpis' => Kpi::where('statut', 'actif')->count(),
            'preuves' => Preuve::where('statut', 'validee')->count(),
            'alertes_critiques' => Alerte::where('niveau_criticite', 'critique')
                ->whereIn('statut', ['detectee', 'notifiee', 'analyse', 'escaladee'])
                ->count(),
            'validations_en_attente' => Validation::whereNull('decision')
                ->orWhere('decision', 'a_completer')
                ->count(),
        ];

        // Derniers PAPA
        $derniersPapas = Papa::with('createur')->latest()->take(5)->get();

        // Alertes récentes
        $alertesRecentes = Alerte::with(['rattachable', 'responsableTraitement'])
            ->whereIn('statut', ['detectee', 'notifiee', 'analyse', 'escaladee'])
            ->latest('date_detection')
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'derniersPapas', 'alertesRecentes'));
    }

    /**
     * Tableau de bord stratégique (Président, Vice-Président, Commissaires)
     */
    public function strategic(): View
    {
        $user = auth()->user();

        // Statistiques au niveau stratégique
        $stats = [
            'papas_actifs' => Papa::where('statut', '!=', 'archive')->count(),
            'objectifs_globaux' => ObjectifGlobal::count(),
            'objectifs_en_cours' => ObjectifGlobal::where('statut', 'en_cours')->count(),
            'objectifs_acheves' => ObjectifGlobal::where('statut', 'acheve')->count(),
            'avancement_physique_moyen' => ObjectifGlobal::avg('avancement_physique') ?? 0,
            'avancement_financier_moyen' => ObjectifGlobal::avg('avancement_financier') ?? 0,
            'kpis_actifs' => Kpi::where('statut', 'actif')->count(),
            'kpis_atteints' => Kpi::where('statut', 'actif')
                ->whereRaw('valeur_actuelle >= valeur_cible')
                ->count(),
            'alertes_critiques' => Alerte::where('niveau_criticite', 'critique')
                ->whereIn('statut', ['detectee', 'notifiee', 'analyse', 'escaladee'])
                ->count(),
            'validations_strategiques' => Validation::where('niveau_validation', 'strategique')
                ->whereNull('decision')
                ->count(),
        ];

        // Objectifs globaux avec avancement
        $objectifsGlobaux = ObjectifGlobal::with(['papa', 'axesStrategiques'])
            ->orderBy('avancement_physique', 'desc')
            ->take(10)
            ->get();

        // KPI stratégiques
        $kpisStrategiques = Kpi::where('statut', 'actif')
            ->whereHas('rattachable', function ($q) {
                $q->whereIn('rattachable_type', [
                    'App\\Models\\ObjectifGlobal',
                    'App\\Models\\AxeStrategique',
                ]);
            })
            ->with('rattachable')
            ->orderBy('valeur_actuelle', 'desc')
            ->take(10)
            ->get();

        // Alertes critiques
        $alertesCritiques = Alerte::where('niveau_criticite', 'critique')
            ->whereIn('statut', ['detectee', 'notifiee', 'analyse', 'escaladee'])
            ->with(['rattachable', 'responsableTraitement'])
            ->latest('date_detection')
            ->take(10)
            ->get();

        return view('dashboards.strategic', compact('stats', 'objectifsGlobaux', 'kpisStrategiques', 'alertesCritiques'));
    }

    /**
     * Tableau de bord sectoriel (Directeurs)
     */
    public function sectoral(): View
    {
        $user = auth()->user();

        // Filtrer par structure de l'utilisateur si applicable
        $structureId = $user->structure_id;

        $query = AxeStrategique::query();
        if ($structureId) {
            $query->where('structure_id', $structureId);
        }

        $stats = [
            'axes_strategiques' => $query->count(),
            'axes_en_cours' => (clone $query)->where('statut', 'en_cours')->count(),
            'actions_prioritaires' => ActionPrioritaire::when($structureId, function ($q) use ($structureId) {
                $q->where('structure_id', $structureId);
            })->count(),
            'activites' => Activite::when($structureId, function ($q) use ($structureId) {
                $q->whereHas('actionPrioritaire', function ($subQ) use ($structureId) {
                    $subQ->where('structure_id', $structureId);
                });
            })->count(),
            'avancement_physique_moyen' => (clone $query)->avg('avancement_physique') ?? 0,
            'avancement_financier_moyen' => (clone $query)->avg('avancement_financier') ?? 0,
            'budget_execute_total' => (clone $query)->sum('budget_execute') ?? 0,
            'cout_total_estime' => (clone $query)->sum('cout_total_estime') ?? 0,
        ];

        // Axes stratégiques avec avancement
        $axesStrategiques = $query->with(['objectifGlobal', 'structure', 'actionsPrioritaires'])
            ->orderBy('avancement_physique', 'desc')
            ->take(10)
            ->get();

        // Actions prioritaires en retard
        $actionsEnRetard = ActionPrioritaire::when($structureId, function ($q) use ($structureId) {
            $q->where('structure_id', $structureId);
        })
        ->where('statut', 'en_retard')
        ->with(['axeStrategique', 'structure'])
        ->latest()
        ->take(10)
        ->get();

        // Alertes sectorielles
        $alertesSectorielles = Alerte::where(function ($query) {
                $query->where('type', 'performance')
                    ->orWhere('type', 'retard');
            })
            ->whereIn('statut', ['detectee', 'notifiee', 'analyse'])
            ->when($structureId, function ($query) use ($structureId) {
                $query->where(function ($inner) use ($structureId) {
                    $inner->whereHasMorph(
                        'rattachable',
                        [ActionPrioritaire::class, AxeStrategique::class],
                        fn ($sub) => $sub->where('structure_id', $structureId)
                    )
                    ->orWhereHasMorph(
                        'rattachable',
                        [Activite::class],
                        fn ($sub) => $sub->where('direction_id', $structureId)
                    );
                });
            })
            ->with(['rattachable', 'responsableTraitement'])
            ->latest('date_detection')
            ->take(10)
            ->get();

        return view('dashboards.sectoral', compact('stats', 'axesStrategiques', 'actionsEnRetard', 'alertesSectorielles', 'structureId'));
    }

    /**
     * Tableau de bord administratif (Secrétaire Général)
     */
    public function administrative(): View
    {
        $user = auth()->user();

        $stats = [
            'papas_actifs' => Papa::where('statut', '!=', 'archive')->count(),
            'activites_total' => Activite::count(),
            'activites_chiffrees' => Activite::whereNotNull('cout_estime_total')->count(),
            'budget_total_estime' => Activite::sum('cout_estime_total') ?? 0,
            'budget_execute_total' => Activite::sum('montant_realise') ?? 0,
            'taux_execution_financiere_moyen' => Activite::avg('taux_execution_financiere') ?? 0,
            'documents_total' => Document::count(),
            'documents_archives' => Document::where('statut', 'archive')->count(),
            'preuves_validees' => Preuve::where('statut', 'validee')->count(),
            'validations_administratives' => Validation::where('niveau_validation', 'administratif')
                ->whereNull('decision')
                ->count(),
        ];

        // Activités avec exécution financière
        $activitesFinancieres = Activite::with(['actionPrioritaire', 'direction'])
            ->whereNotNull('cout_estime_total')
            ->orderBy('taux_execution_financiere', 'desc')
            ->take(10)
            ->get();

        // Activités non chiffrées
        $activitesNonChiffrees = Activite::whereNull('cout_estime_total')
            ->with(['actionPrioritaire', 'direction'])
            ->latest()
            ->take(10)
            ->get();

        // Documents récents
        $documentsRecents = Document::with(['auteur', 'rattachable'])
            ->whereNull('date_archivage')
            ->latest()
            ->take(10)
            ->get();

        // Validations administratives en attente
        $validationsAdministratives = Validation::where('niveau_validation', 'administratif')
            ->whereNull('decision')
            ->orWhere('decision', 'a_completer')
            ->with(['validable', 'validateur'])
            ->latest()
            ->take(10)
            ->get();

        return view('dashboards.administrative', compact('stats', 'activitesFinancieres', 'activitesNonChiffrees', 'documentsRecents', 'validationsAdministratives'));
    }

    /**
     * Tableau de bord opérationnel (Responsables opérationnels)
     */
    public function operational(): View
    {
        $user = auth()->user();

        // Filtrer par responsable
        $userId = $user->id;

        $stats = [
            'taches_assignees' => Tache::where('responsable_id', $userId)->count(),
            'taches_en_cours' => Tache::where('responsable_id', $userId)
                ->where('statut', 'en_cours')
                ->count(),
            'taches_achevees' => Tache::where('responsable_id', $userId)
                ->where('statut', 'achevee')
                ->count(),
            'taches_en_retard' => Tache::where('responsable_id', $userId)
                ->where('statut', 'en_retard')
                ->count(),
            'avancement_moyen' => Tache::where('responsable_id', $userId)
                ->avg('avancement') ?? 0,
            'activites_assignees' => Activite::where('responsable_operationnel_id', $userId)->count(),
            'preuves_a_deposer' => Preuve::where('auteur_depot_id', $userId)
                ->where('statut', 'a_completer')
                ->count(),
            'alertes_assignees' => Alerte::where('responsable_traitement_id', $userId)
                ->whereIn('statut', ['detectee', 'notifiee', 'analyse'])
                ->count(),
        ];

        // Tâches assignées
        $tachesAssignees = Tache::where('responsable_id', $userId)
            ->with(['activite', 'direction'])
            ->orderBy('date_fin_prevu', 'asc')
            ->take(10)
            ->get();

        // Activités assignées (via action prioritaire responsable)
        $activitesAssignees = Activite::whereHas('actionPrioritaire', function ($q) use ($userId) {
            $q->where('responsable_id', $userId);
        })
        ->orWhere('responsable_operationnel_id', $userId)
        ->with(['actionPrioritaire', 'direction'])
        ->orderBy('date_fin_prevu', 'asc')
        ->take(10)
        ->get();

        // Preuves à compléter
        $preuvesACompleter = Preuve::where('auteur_depot_id', $userId)
            ->where('statut', 'a_completer')
            ->with(['rattachable', 'document'])
            ->latest()
            ->take(10)
            ->get();

        // Alertes assignées
        $alertesAssignees = Alerte::where('responsable_traitement_id', $userId)
            ->whereIn('statut', ['detectee', 'notifiee', 'analyse'])
            ->with(['rattachable', 'auteur'])
            ->orderBy('niveau_criticite', 'desc')
            ->latest('date_detection')
            ->take(10)
            ->get();

        return view('dashboards.operational', compact('stats', 'tachesAssignees', 'activitesAssignees', 'preuvesACompleter', 'alertesAssignees'));
    }

    /**
     * Tableau de bord contrôle/audit (Audit Interne, ACC, CFC)
     */
    public function control(): View
    {
        $user = auth()->user();

        $stats = [
            'validations_en_attente' => Validation::whereNull('decision')
                ->orWhere('decision', 'a_completer')
                ->count(),
            'validations_rejetees' => Validation::where('decision', 'rejete')->count(),
            'preuves_soumises' => Preuve::where('statut', 'soumise')->count(),
            'preuves_validees' => Preuve::where('statut', 'validee')->count(),
            'preuves_rejetees' => Preuve::where('statut', 'rejetee')->count(),
            'alertes_non_traitees' => Alerte::whereIn('statut', ['detectee', 'notifiee', 'analyse'])
                ->count(),
            'alertes_escaladees' => Alerte::where('statut', 'escaladee')->count(),
            'documents_archives' => Document::where('statut', 'archive')->count(),
            'kpis_non_atteints' => Kpi::where('statut', 'actif')
                ->whereRaw('valeur_actuelle < valeur_cible')
                ->count(),
        ];

        // Validations en attente
        $validationsEnAttente = Validation::whereNull('decision')
            ->orWhere('decision', 'a_completer')
            ->with(['validable', 'validateur'])
            ->orderBy('niveau_validation', 'desc')
            ->latest()
            ->take(10)
            ->get();

        // Preuves à valider
        $preuvesAValider = Preuve::where('statut', 'soumise')
            ->orWhere('statut', 'a_completer')
            ->with(['rattachable', 'auteurDepot', 'document'])
            ->latest()
            ->take(10)
            ->get();

        // Alertes non traitées
        $alertesNonTraitees = Alerte::whereIn('statut', ['detectee', 'notifiee', 'analyse', 'escaladee'])
            ->with(['rattachable', 'responsableTraitement', 'auteur'])
            ->orderBy('niveau_criticite', 'desc')
            ->latest('date_detection')
            ->take(10)
            ->get();

        // KPI non atteints
        $kpisNonAtteints = Kpi::where('statut', 'actif')
            ->whereRaw('valeur_actuelle < valeur_cible')
            ->with(['rattachable', 'responsableSuivi'])
            ->orderByRaw('(valeur_cible - valeur_actuelle) DESC')
            ->take(10)
            ->get();

        return view('dashboards.control', compact('stats', 'validationsEnAttente', 'preuvesAValider', 'alertesNonTraitees', 'kpisNonAtteints'));
    }
}

