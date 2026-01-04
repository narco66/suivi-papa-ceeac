<?php

namespace App\Http\Controllers;

use App\Models\Kpi;
use App\Models\ObjectifGlobal;
use App\Models\AxeStrategique;
use App\Models\ActionPrioritaire;
use App\Models\Activite;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Str;

class KpiController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:kpis.view')->only(['index', 'show']);
        $this->middleware('permission:kpis.create')->only(['create', 'store']);
        $this->middleware('permission:kpis.edit')->only(['edit', 'update']);
        $this->middleware('permission:kpis.delete')->only(['destroy']);
        $this->middleware('permission:kpis.update-valeur')->only(['updateValeur']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        $query = Kpi::with(['rattachable', 'responsableSuivi']);

        // Filtres
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('rattachable_type')) {
            $query->where('rattachable_type', $request->rattachable_type);
        }

        if ($request->filled('responsable_suivi_id')) {
            $query->where('responsable_suivi_id', $request->responsable_suivi_id);
        }

        $kpis = $query->latest()->paginate(20);

        if ($request->wantsJson()) {
            return response()->json($kpis);
        }

        // Données pour les filtres
        $types = ['quantitatif', 'qualitatif', 'binaire', 'financier', 'temporel'];
        $statuts = ['brouillon', 'actif', 'archive'];
        $rattachableTypes = [
            'App\\Models\\ObjectifGlobal' => 'Objectif Global',
            'App\\Models\\AxeStrategique' => 'Axe Stratégique',
            'App\\Models\\ActionPrioritaire' => 'Action Prioritaire',
            'App\\Models\\Activite' => 'Activité',
        ];
        $responsables = User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['Directeur', 'Commissaire', 'Secrétaire Général']);
        })->get();

        return view('kpis.index', compact('kpis', 'types', 'statuts', 'rattachableTypes', 'responsables'));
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

        $types = ['quantitatif', 'qualitatif', 'binaire', 'financier', 'temporel'];
        $periodicites = ['mensuelle', 'trimestrielle', 'semestrielle', 'annuelle'];
        $statuts = ['brouillon', 'actif', 'archive'];
        $responsables = User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['Directeur', 'Commissaire', 'Secrétaire Général']);
        })->get();

        return view('kpis.create', compact('rattachable', 'rattachableType', 'types', 'periodicites', 'statuts', 'responsables'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'intitule' => 'required|string|max:255',
            'description' => 'nullable|string',
            'rattachable_type' => 'required|string|in:App\\Models\\ObjectifGlobal,App\\Models\\AxeStrategique,App\\Models\\ActionPrioritaire,App\\Models\\Activite',
            'rattachable_id' => 'required|integer',
            'type' => 'required|in:quantitatif,qualitatif,binaire,financier,temporel',
            'methode_calcul' => 'nullable|string|max:255',
            'source_donnees' => 'nullable|string|max:255',
            'periodicite_mesure' => 'nullable|in:mensuelle,trimestrielle,semestrielle,annuelle',
            'valeur_cible' => 'nullable|numeric|min:0',
            'valeur_actuelle' => 'nullable|numeric|min:0',
            'valeur_baseline' => 'nullable|numeric|min:0',
            'seuil_alerte_bas' => 'nullable|numeric',
            'seuil_alerte_haut' => 'nullable|numeric',
            'responsable_suivi_id' => 'nullable|exists:users,id',
            'statut' => 'nullable|in:brouillon,actif,archive',
            'calcul_automatique' => 'nullable|boolean',
        ]);

        // Vérifier que l'objet rattachable existe
        $modelClass = $this->getModelClass($validated['rattachable_type']);
        if (!$modelClass) {
            return back()->withErrors(['rattachable_type' => 'Type de rattachement invalide.'])->withInput();
        }

        $rattachable = $modelClass::find($validated['rattachable_id']);
        if (!$rattachable) {
            return back()->withErrors(['rattachable_id' => 'L\'objet rattachable n\'existe pas.'])->withInput();
        }

        // Générer un code unique
        $code = $this->generateCode($validated['rattachable_type'], $validated['rattachable_id']);

        $kpi = Kpi::create([
            'code' => $code,
            'intitule' => $validated['intitule'],
            'description' => $validated['description'] ?? null,
            'rattachable_type' => $validated['rattachable_type'],
            'rattachable_id' => $validated['rattachable_id'],
            'type' => $validated['type'],
            'methode_calcul' => $validated['methode_calcul'] ?? null,
            'source_donnees' => $validated['source_donnees'] ?? null,
            'periodicite_mesure' => $validated['periodicite_mesure'] ?? 'annuelle',
            'valeur_cible' => $validated['valeur_cible'] ?? null,
            'valeur_actuelle' => $validated['valeur_actuelle'] ?? 0,
            'valeur_baseline' => $validated['valeur_baseline'] ?? null,
            'seuil_alerte_bas' => $validated['seuil_alerte_bas'] ?? null,
            'seuil_alerte_haut' => $validated['seuil_alerte_haut'] ?? null,
            'responsable_suivi_id' => $validated['responsable_suivi_id'] ?? null,
            'statut' => $validated['statut'] ?? 'brouillon',
            'calcul_automatique' => $validated['calcul_automatique'] ?? false,
        ]);

        if ($request->wantsJson()) {
            return response()->json($kpi, 201);
        }

        return redirect()->route('kpis.show', $kpi)
            ->with('success', 'KPI créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kpi $kpi): View|JsonResponse
    {
        $kpi->load(['rattachable', 'responsableSuivi']);

        if (request()->wantsJson()) {
            return response()->json($kpi);
        }

        return view('kpis.show', compact('kpi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kpi $kpi): View
    {
        $kpi->load('rattachable');

        $types = ['quantitatif', 'qualitatif', 'binaire', 'financier', 'temporel'];
        $periodicites = ['mensuelle', 'trimestrielle', 'semestrielle', 'annuelle'];
        $statuts = ['brouillon', 'actif', 'archive'];
        $responsables = User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['Directeur', 'Commissaire', 'Secrétaire Général']);
        })->get();

        return view('kpis.edit', compact('kpi', 'types', 'periodicites', 'statuts', 'responsables'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kpi $kpi): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'intitule' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:quantitatif,qualitatif,binaire,financier,temporel',
            'methode_calcul' => 'nullable|string|max:255',
            'source_donnees' => 'nullable|string|max:255',
            'periodicite_mesure' => 'nullable|in:mensuelle,trimestrielle,semestrielle,annuelle',
            'valeur_cible' => 'nullable|numeric|min:0',
            'valeur_actuelle' => 'nullable|numeric|min:0',
            'valeur_baseline' => 'nullable|numeric|min:0',
            'seuil_alerte_bas' => 'nullable|numeric',
            'seuil_alerte_haut' => 'nullable|numeric',
            'responsable_suivi_id' => 'nullable|exists:users,id',
            'statut' => 'nullable|in:brouillon,actif,archive',
            'calcul_automatique' => 'nullable|boolean',
        ]);

        $kpi->update($validated);

        if ($request->wantsJson()) {
            return response()->json($kpi);
        }

        return redirect()->route('kpis.show', $kpi)
            ->with('success', 'KPI mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kpi $kpi): RedirectResponse|JsonResponse
    {
        $kpi->delete();

        if (request()->wantsJson()) {
            return response()->json(['message' => 'KPI supprimé avec succès.']);
        }

        return redirect()->route('kpis.index')
            ->with('success', 'KPI supprimé avec succès.');
    }

    /**
     * Mettre à jour la valeur actuelle du KPI
     */
    public function updateValeur(Request $request, Kpi $kpi): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'valeur_actuelle' => 'required|numeric|min:0',
            'date_mesure' => 'nullable|date',
        ]);

        // Récupérer l'historique existant
        $historique = $kpi->valeurs_historiques ?? [];

        // Ajouter la nouvelle mesure à l'historique
        $historique[] = [
            'valeur' => $validated['valeur_actuelle'],
            'date' => $validated['date_mesure'] ?? now()->toDateString(),
            'mesure_par' => auth()->id(),
        ];

        // Mettre à jour le KPI
        $kpi->update([
            'valeur_actuelle' => $validated['valeur_actuelle'],
            'valeurs_historiques' => $historique,
        ]);

        if ($request->wantsJson()) {
            return response()->json($kpi);
        }

        return redirect()->route('kpis.show', $kpi)
            ->with('success', 'Valeur du KPI mise à jour avec succès.');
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
        ];

        return $models[$type] ?? null;
    }

    /**
     * Générer un code unique pour le KPI
     */
    private function generateCode(string $rattachableType, int $rattachableId): string
    {
        $prefix = 'KPI';
        $typePrefix = match ($rattachableType) {
            'App\\Models\\ObjectifGlobal' => 'OG',
            'App\\Models\\AxeStrategique' => 'AS',
            'App\\Models\\ActionPrioritaire' => 'AP',
            'App\\Models\\Activite' => 'ACT',
            default => 'GEN',
        };

        $count = Kpi::where('rattachable_type', $rattachableType)
            ->where('rattachable_id', $rattachableId)
            ->count() + 1;

        return sprintf('%s-%s-%d-%03d', $prefix, $typePrefix, $rattachableId, $count);
    }
}


