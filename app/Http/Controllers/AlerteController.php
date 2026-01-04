<?php

namespace App\Http\Controllers;

use App\Models\Alerte;
use App\Models\ObjectifGlobal;
use App\Models\AxeStrategique;
use App\Models\ActionPrioritaire;
use App\Models\Activite;
use App\Models\Tache;
use App\Models\Kpi;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Str;

class AlerteController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:alertes.view')->only(['index', 'show']);
        $this->middleware('permission:alertes.create')->only(['create', 'store']);
        $this->middleware('permission:alertes.edit')->only(['edit', 'update']);
        $this->middleware('permission:alertes.delete')->only(['destroy']);
        $this->middleware('permission:alertes.traiter')->only(['traiter', 'cloturer', 'escalader']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        $query = Alerte::with(['rattachable', 'auteur', 'responsableTraitement']);

        // Filtres
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('niveau_criticite')) {
            $query->where('niveau_criticite', $request->niveau_criticite);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('rattachable_type')) {
            $query->where('rattachable_type', $request->rattachable_type);
        }

        if ($request->filled('responsable_traitement_id')) {
            $query->where('responsable_traitement_id', $request->responsable_traitement_id);
        }

        if ($request->filled('detection_automatique')) {
            $query->where('detection_automatique', $request->detection_automatique === '1');
        }

        // Filtrer par alertes non traitées
        if ($request->filled('non_traitees') && $request->non_traitees) {
            $query->whereIn('statut', ['detectee', 'notifiee', 'analyse', 'escaladee']);
        }

        $alertes = $query->latest('date_detection')->paginate(20);

        if ($request->wantsJson()) {
            return response()->json($alertes);
        }

        // Données pour les filtres
        $types = ['retard', 'performance', 'financier', 'conformite', 'risque_strategique'];
        $niveauxCriticite = ['faible', 'moyen', 'eleve', 'critique'];
        $statuts = ['detectee', 'notifiee', 'analyse', 'traitee', 'escaladee', 'cloturee'];
        $rattachableTypes = [
            'App\\Models\\ObjectifGlobal' => 'Objectif Global',
            'App\\Models\\AxeStrategique' => 'Axe Stratégique',
            'App\\Models\\ActionPrioritaire' => 'Action Prioritaire',
            'App\\Models\\Activite' => 'Activité',
            'App\\Models\\Tache' => 'Tâche',
            'App\\Models\\Kpi' => 'KPI',
        ];
        $responsables = User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['Directeur', 'Commissaire', 'Secrétaire Général', 'Président', 'Vice-Président']);
        })->get();

        return view('alertes.index', compact('alertes', 'types', 'niveauxCriticite', 'statuts', 'rattachableTypes', 'responsables'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $rattachable = null;
        $rattachableType = $request->get('rattachable_type');
        $rattachableId = $request->get('rattachable_id');

        if ($rattachableType && $rattachableId) {
            $modelClass = $this->getModelClass($rattachableType);
            if ($modelClass) {
                $rattachable = $modelClass::find($rattachableId);
            }
        }

        $types = ['retard', 'performance', 'financier', 'conformite', 'risque_strategique'];
        $niveauxCriticite = ['faible', 'moyen', 'eleve', 'critique'];
        $statuts = ['detectee', 'notifiee', 'analyse'];
        $responsables = User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['Directeur', 'Commissaire', 'Secrétaire Général', 'Président', 'Vice-Président']);
        })->get();

        return view('alertes.create', compact('rattachable', 'rattachableType', 'types', 'niveauxCriticite', 'statuts', 'responsables'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'rattachable_type' => 'nullable|string|in:App\\Models\\ObjectifGlobal,App\\Models\\AxeStrategique,App\\Models\\ActionPrioritaire,App\\Models\\Activite,App\\Models\\Tache,App\\Models\\Kpi',
            'rattachable_id' => 'nullable|integer|required_with:rattachable_type',
            'type' => 'required|in:retard,performance,financier,conformite,risque_strategique',
            'niveau_criticite' => 'required|in:faible,moyen,eleve,critique',
            'statut' => 'nullable|in:detectee,notifiee,analyse',
            'responsable_traitement_id' => 'nullable|exists:users,id',
        ]);

        // Vérifier que l'objet rattachable existe si fourni
        if ($request->filled('rattachable_type') && $request->filled('rattachable_id')) {
            $modelClass = $this->getModelClass($validated['rattachable_type']);
            if (!$modelClass) {
                return back()->withErrors(['rattachable_type' => 'Type de rattachement invalide.'])->withInput();
            }

            $rattachable = $modelClass::find($validated['rattachable_id']);
            if (!$rattachable) {
                return back()->withErrors(['rattachable_id' => 'L\'objet rattachable n\'existe pas.'])->withInput();
            }
        }

        // Générer un code unique
        $code = $this->generateCode($validated['type']);

        $alerte = Alerte::create([
            'code' => $code,
            'titre' => $validated['titre'],
            'description' => $validated['description'],
            'rattachable_type' => $validated['rattachable_type'] ?? null,
            'rattachable_id' => $validated['rattachable_id'] ?? null,
            'type' => $validated['type'],
            'niveau_criticite' => $validated['niveau_criticite'],
            'statut' => $validated['statut'] ?? 'detectee',
            'detection_automatique' => false, // Créée manuellement
            'auteur_id' => auth()->id(),
            'responsable_traitement_id' => $validated['responsable_traitement_id'] ?? null,
            'date_detection' => now(),
        ]);

        if ($request->wantsJson()) {
            return response()->json($alerte, 201);
        }

        return redirect()->route('alertes.show', $alerte)
            ->with('success', 'Alerte créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Alerte $alerte): View|JsonResponse
    {
        $alerte->load(['rattachable', 'auteur', 'responsableTraitement']);

        if (request()->wantsJson()) {
            return response()->json($alerte);
        }

        return view('alertes.show', compact('alerte'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Alerte $alerte): View
    {
        $alerte->load('rattachable');

        $types = ['retard', 'performance', 'financier', 'conformite', 'risque_strategique'];
        $niveauxCriticite = ['faible', 'moyen', 'eleve', 'critique'];
        $statuts = ['detectee', 'notifiee', 'analyse', 'traitee', 'escaladee', 'cloturee'];
        $responsables = User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['Directeur', 'Commissaire', 'Secrétaire Général', 'Président', 'Vice-Président']);
        })->get();

        return view('alertes.edit', compact('alerte', 'types', 'niveauxCriticite', 'statuts', 'responsables'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Alerte $alerte): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:retard,performance,financier,conformite,risque_strategique',
            'niveau_criticite' => 'required|in:faible,moyen,eleve,critique',
            'statut' => 'required|in:detectee,notifiee,analyse,traitee,escaladee,cloturee',
            'responsable_traitement_id' => 'nullable|exists:users,id',
            'action_corrective' => 'nullable|string',
            'commentaire' => 'nullable|string',
        ]);

        // Mettre à jour les dates selon le statut
        if ($validated['statut'] === 'notifiee' && !$alerte->date_notification) {
            $validated['date_notification'] = now();
        } elseif ($validated['statut'] === 'traitee' && !$alerte->date_traitement) {
            $validated['date_traitement'] = now();
        } elseif ($validated['statut'] === 'cloturee' && !$alerte->date_cloture) {
            $validated['date_cloture'] = now();
        }

        $alerte->update($validated);

        if ($request->wantsJson()) {
            return response()->json($alerte);
        }

        return redirect()->route('alertes.show', $alerte)
            ->with('success', 'Alerte mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Alerte $alerte): RedirectResponse|JsonResponse
    {
        $alerte->delete();

        if (request()->wantsJson()) {
            return response()->json(['message' => 'Alerte supprimée avec succès.']);
        }

        return redirect()->route('alertes.index')
            ->with('success', 'Alerte supprimée avec succès.');
    }

    /**
     * Traiter une alerte
     */
    public function traiter(Request $request, Alerte $alerte): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'action_corrective' => 'required|string|max:2000',
            'commentaire' => 'nullable|string|max:1000',
        ]);

        $alerte->update([
            'statut' => 'traitee',
            'action_corrective' => $validated['action_corrective'],
            'commentaire' => $validated['commentaire'] ?? null,
            'date_traitement' => now(),
        ]);

        if ($request->wantsJson()) {
            return response()->json($alerte);
        }

        return redirect()->route('alertes.show', $alerte)
            ->with('success', 'Alerte traitée avec succès.');
    }

    /**
     * Clôturer une alerte
     */
    public function cloturer(Request $request, Alerte $alerte): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'commentaire' => 'nullable|string|max:1000',
        ]);

        $alerte->update([
            'statut' => 'cloturee',
            'commentaire' => $validated['commentaire'] ?? $alerte->commentaire,
            'date_cloture' => now(),
        ]);

        if ($request->wantsJson()) {
            return response()->json($alerte);
        }

        return redirect()->route('alertes.show', $alerte)
            ->with('success', 'Alerte clôturée avec succès.');
    }

    /**
     * Escalader une alerte
     */
    public function escalader(Request $request, Alerte $alerte): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'commentaire' => 'required|string|max:1000',
            'responsable_traitement_id' => 'nullable|exists:users,id',
        ]);

        $alerte->update([
            'statut' => 'escaladee',
            'niveau_escalade' => $alerte->niveau_escalade + 1,
            'responsable_traitement_id' => $validated['responsable_traitement_id'] ?? $alerte->responsable_traitement_id,
            'commentaire' => $validated['commentaire'],
        ]);

        if ($request->wantsJson()) {
            return response()->json($alerte);
        }

        return redirect()->route('alertes.show', $alerte)
            ->with('success', 'Alerte escaladée avec succès.');
    }

    /**
     * Notifier une alerte
     */
    public function notifier(Alerte $alerte): RedirectResponse|JsonResponse
    {
        $alerte->update([
            'statut' => 'notifiee',
            'date_notification' => now(),
        ]);

        if (request()->wantsJson()) {
            return response()->json($alerte);
        }

        return redirect()->route('alertes.show', $alerte)
            ->with('success', 'Alerte notifiée.');
    }

    /**
     * Obtenir la classe du modèle à partir du type
     */
    private function getModelClass(string $type): ?string
    {
        $models = [
            'App\\Models\\ObjectifGlobal' => ObjectifGlobal::class,
            'App\\Models\\AxeStrategique' => AxeStrategique::class,
            'App\\Models\\ActionPrioritaire' => ActionPrioritaire::class,
            'App\\Models\\Activite' => Activite::class,
            'App\\Models\\Tache' => Tache::class,
            'App\\Models\\Kpi' => Kpi::class,
        ];

        return $models[$type] ?? null;
    }

    /**
     * Générer un code unique pour l'alerte
     */
    private function generateCode(string $type): string
    {
        $prefix = 'ALT';
        $typePrefix = match ($type) {
            'retard' => 'RET',
            'performance' => 'PERF',
            'financier' => 'FIN',
            'conformite' => 'CONF',
            'risque_strategique' => 'RISK',
            default => 'GEN',
        };

        $count = Alerte::where('type', $type)
            ->whereYear('created_at', now()->year)
            ->count() + 1;

        return sprintf('%s-%s-%s-%04d', $prefix, $typePrefix, now()->format('Y'), $count);
    }
}


