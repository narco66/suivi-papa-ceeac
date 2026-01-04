<?php

namespace App\Http\Controllers;

use App\Models\AxeStrategique;
use App\Models\ObjectifGlobal;
use App\Services\AvancementService;
use App\Services\ConsolidationService;
use App\Services\FinanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AxeStrategiqueController extends Controller
{
    public function __construct(
        protected AvancementService $avancementService,
        protected FinanceService $financeService,
        protected ConsolidationService $consolidationService
    ) {
        $this->middleware('permission:axes-strategiques.view')->only(['index', 'show']);
        $this->middleware('permission:axes-strategiques.create')->only(['create', 'store']);
        $this->middleware('permission:axes-strategiques.edit')->only(['edit', 'update']);
        $this->middleware('permission:axes-strategiques.delete')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        $query = AxeStrategique::with(['objectifGlobal', 'structure', 'responsable', 'actionsPrioritaires']);

        if ($request->filled('objectif_global_id')) {
            $query->where('objectif_global_id', $request->objectif_global_id);
        }

        if ($request->filled('structure_id')) {
            $query->where('structure_id', $request->structure_id);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $axes = $query->latest()->paginate(15);

        if ($request->wantsJson()) {
            return response()->json($axes);
        }

        return view('axes-strategiques.index', compact('axes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $objectifGlobal = null;
        if ($request->filled('objectif_global_id')) {
            $objectifGlobal = ObjectifGlobal::findOrFail($request->objectif_global_id);
        }

        return view('axes-strategiques.create', compact('objectifGlobal'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'objectif_global_id' => 'required|exists:objectifs_globaux,id',
            'code' => 'required|string|max:50|unique:axes_strategiques,code',
            'structure_id' => 'nullable|exists:structures,id',
            'intitule' => 'required|string|max:255',
            'description' => 'required|string',
            'responsable_id' => 'nullable|exists:users,id',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'priorite' => 'nullable|in:elevee,moyenne,faible',
        ]);

        $axe = AxeStrategique::create([
            ...$validated,
            'statut' => 'brouillon',
        ]);

        // Consolider l'objectif global
        if ($axe->objectifGlobal) {
            $this->avancementService->consoliderObjectifGlobal($axe->objectifGlobal);
            $this->financeService->consoliderObjectifGlobal($axe->objectifGlobal);
        }

        if ($request->wantsJson()) {
            return response()->json($axe, 201);
        }

        return redirect()->route('axes-strategiques.show', $axe)->with('success', 'Axe stratégique créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, AxeStrategique $axeStrategique): View|JsonResponse
    {
        $axeStrategique->load([
            'objectifGlobal.papa',
            'structure',
            'responsable',
            'actionsPrioritaires.activites',
            'kpis',
            'documents',
            'preuves',
            'alertes',
        ]);

        if ($request->wantsJson()) {
            return response()->json($axeStrategique);
        }

        return view('axes-strategiques.show', compact('axeStrategique'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AxeStrategique $axeStrategique): View
    {
        $axeStrategique->load(['objectifGlobal', 'structure']);
        return view('axes-strategiques.edit', compact('axeStrategique'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AxeStrategique $axeStrategique): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'code' => 'sometimes|required|string|max:50|unique:axes_strategiques,code,' . $axeStrategique->id,
            'intitule' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'responsable_id' => 'nullable|exists:users,id',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'priorite' => 'nullable|in:elevee,moyenne,faible',
        ]);

        $axeStrategique->update($validated);

        // Consolider
        if ($axeStrategique->objectifGlobal) {
            $this->avancementService->consoliderObjectifGlobal($axeStrategique->objectifGlobal);
            $this->financeService->consoliderObjectifGlobal($axeStrategique->objectifGlobal);
        }

        if ($request->wantsJson()) {
            return response()->json($axeStrategique);
        }

        return redirect()->route('axes-strategiques.show', $axeStrategique)->with('success', 'Axe stratégique mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AxeStrategique $axeStrategique): RedirectResponse|JsonResponse
    {
        $objectifGlobal = $axeStrategique->objectifGlobal;
        $axeStrategique->delete();

        // Consolider l'objectif global
        if ($objectifGlobal) {
            $this->avancementService->consoliderObjectifGlobal($objectifGlobal);
            $this->financeService->consoliderObjectifGlobal($objectifGlobal);
        }

        if (request()->wantsJson()) {
            return response()->json(['message' => 'Axe stratégique supprimé avec succès.']);
        }

        return redirect()->route('objectifs-globaux.show', $objectifGlobal)->with('success', 'Axe stratégique supprimé avec succès.');
    }
}
