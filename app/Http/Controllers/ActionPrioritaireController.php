<?php

namespace App\Http\Controllers;

use App\Models\ActionPrioritaire;
use App\Models\AxeStrategique;
use App\Services\AvancementService;
use App\Services\ConsolidationService;
use App\Services\FinanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActionPrioritaireController extends Controller
{
    public function __construct(
        protected AvancementService $avancementService,
        protected FinanceService $financeService,
        protected ConsolidationService $consolidationService
    ) {
        $this->authorizeResource(ActionPrioritaire::class, 'actionPrioritaire');
        $this->middleware('permission:actions-prioritaires.view')->only(['index', 'show']);
        $this->middleware('permission:actions-prioritaires.create')->only(['create', 'store']);
        $this->middleware('permission:actions-prioritaires.edit')->only(['edit', 'update']);
        $this->middleware('permission:actions-prioritaires.delete')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        $query = ActionPrioritaire::with(['axeStrategique', 'structure', 'responsable', 'activites']);

        if ($request->filled('axe_strategique_id')) {
            $query->where('axe_strategique_id', $request->axe_strategique_id);
        }

        if ($request->filled('structure_id')) {
            $query->where('structure_id', $request->structure_id);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $actions = $query->latest()->paginate(15);

        if ($request->wantsJson()) {
            return response()->json($actions);
        }

        return view('actions-prioritaires.index', compact('actions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $axeStrategique = null;
        if ($request->filled('axe_strategique_id')) {
            $axeStrategique = AxeStrategique::findOrFail($request->axe_strategique_id);
        }

        return view('actions-prioritaires.create', compact('axeStrategique'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'axe_strategique_id' => 'required|exists:axes_strategiques,id',
            'code' => 'required|string|max:50|unique:actions_prioritaires,code',
            'structure_id' => 'nullable|exists:structures,id',
            'intitule' => 'required|string|max:255',
            'description' => 'required|string',
            'responsable_id' => 'nullable|exists:users,id',
            'priorite' => 'nullable|in:elevee,moyenne,faible',
            'date_debut_prevu' => 'nullable|date',
            'date_fin_prevu' => 'nullable|date|after_or_equal:date_debut_prevu',
        ]);

        $action = ActionPrioritaire::create([
            ...$validated,
            'statut' => 'brouillon',
        ]);

        // Consolider l'axe stratégique
        if ($action->axeStrategique) {
            $this->avancementService->consoliderAxeStrategique($action->axeStrategique);
            $this->financeService->consoliderAxeStrategique($action->axeStrategique);
        }

        if ($request->wantsJson()) {
            return response()->json($action, 201);
        }

        return redirect()->route('actions-prioritaires.show', $action)->with('success', 'Action prioritaire créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, ActionPrioritaire $actionPrioritaire): View|JsonResponse
    {
        $actionPrioritaire->load([
            'axeStrategique.objectifGlobal',
            'structure',
            'responsable',
            'activites.taches',
            'kpis',
            'documents',
            'preuves',
            'validations',
            'alertes',
        ]);

        if ($request->wantsJson()) {
            return response()->json($actionPrioritaire);
        }

        return view('actions-prioritaires.show', compact('actionPrioritaire'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ActionPrioritaire $actionPrioritaire): View
    {
        $actionPrioritaire->load(['axeStrategique', 'structure']);
        return view('actions-prioritaires.edit', compact('actionPrioritaire'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ActionPrioritaire $actionPrioritaire): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'code' => 'sometimes|required|string|max:50|unique:actions_prioritaires,code,' . $actionPrioritaire->id,
            'intitule' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'responsable_id' => 'nullable|exists:users,id',
            'priorite' => 'nullable|in:elevee,moyenne,faible',
            'date_debut_prevu' => 'nullable|date',
            'date_fin_prevu' => 'nullable|date|after_or_equal:date_debut_prevu',
            'statut' => 'nullable|in:brouillon,validee,en_cours,achevee,suspendue,annulee',
        ]);

        $actionPrioritaire->update($validated);

        // Consolider l'axe stratégique
        if ($actionPrioritaire->axeStrategique) {
            $this->avancementService->consoliderAxeStrategique($actionPrioritaire->axeStrategique);
            $this->financeService->consoliderAxeStrategique($actionPrioritaire->axeStrategique);
        }

        if ($request->wantsJson()) {
            return response()->json($actionPrioritaire);
        }

        return redirect()->route('actions-prioritaires.show', $actionPrioritaire)->with('success', 'Action prioritaire mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ActionPrioritaire $actionPrioritaire): RedirectResponse|JsonResponse
    {
        $axeStrategique = $actionPrioritaire->axeStrategique;
        $actionPrioritaire->delete();

        // Consolider l'axe stratégique
        if ($axeStrategique) {
            $this->avancementService->consoliderAxeStrategique($axeStrategique);
            $this->financeService->consoliderAxeStrategique($axeStrategique);
        }

        if (request()->wantsJson()) {
            return response()->json(['message' => 'Action prioritaire supprimée avec succès.']);
        }

        return redirect()->route('axes-strategiques.show', $axeStrategique)->with('success', 'Action prioritaire supprimée avec succès.');
    }
}
