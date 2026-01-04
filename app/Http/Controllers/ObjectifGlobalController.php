<?php

namespace App\Http\Controllers;

use App\Models\ObjectifGlobal;
use App\Models\Papa;
use App\Services\ConsolidationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ObjectifGlobalController extends Controller
{
    public function __construct(
        protected ConsolidationService $consolidationService
    ) {
        $this->middleware('permission:objectifs-globaux.view')->only(['index', 'show']);
        $this->middleware('permission:objectifs-globaux.create')->only(['create', 'store']);
        $this->middleware('permission:objectifs-globaux.edit')->only(['edit', 'update']);
        $this->middleware('permission:objectifs-globaux.delete')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        $query = ObjectifGlobal::with(['papa', 'axesStrategiques']);

        if ($request->filled('papa_id')) {
            $query->where('papa_id', $request->papa_id);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $objectifs = $query->latest()->paginate(15);

        if ($request->wantsJson()) {
            return response()->json($objectifs);
        }

        return view('objectifs-globaux.index', compact('objectifs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $papa = null;
        if ($request->filled('papa_id')) {
            $papa = Papa::findOrFail($request->papa_id);
        }

        return view('objectifs-globaux.create', compact('papa'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'papa_id' => 'required|exists:papas,id',
            'code' => 'required|string|max:50|unique:objectifs_globaux,code',
            'intitule' => 'required|string|max:255',
            'description' => 'required|string',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
        ]);

        $objectif = ObjectifGlobal::create([
            ...$validated,
            'statut' => 'brouillon',
        ]);

        if ($request->wantsJson()) {
            return response()->json($objectif, 201);
        }

        return redirect()->route('objectifs-globaux.show', $objectif)->with('success', 'Objectif global créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, ObjectifGlobal $objectifGlobal): View|JsonResponse
    {
        $objectifGlobal->load([
            'papa',
            'axesStrategiques.actionsPrioritaires.activites',
            'kpis',
            'documents',
            'preuves',
        ]);

        if ($request->wantsJson()) {
            return response()->json($objectifGlobal);
        }

        return view('objectifs-globaux.show', compact('objectifGlobal'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ObjectifGlobal $objectifGlobal): View
    {
        $objectifGlobal->load('papa');
        return view('objectifs-globaux.edit', compact('objectifGlobal'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ObjectifGlobal $objectifGlobal): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'code' => 'sometimes|required|string|max:50|unique:objectifs_globaux,code,' . $objectifGlobal->id,
            'intitule' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
        ]);

        $objectifGlobal->update($validated);

        // Consolider le PAPA si nécessaire
        if ($objectifGlobal->papa) {
            $this->consolidationService->consoliderAvancement($objectifGlobal->papa);
        }

        if ($request->wantsJson()) {
            return response()->json($objectifGlobal);
        }

        return redirect()->route('objectifs-globaux.show', $objectifGlobal)->with('success', 'Objectif global mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ObjectifGlobal $objectifGlobal): RedirectResponse|JsonResponse
    {
        $papa = $objectifGlobal->papa;
        $objectifGlobal->delete();

        // Consolider le PAPA
        if ($papa) {
            $this->consolidationService->consoliderAvancement($papa);
        }

        if (request()->wantsJson()) {
            return response()->json(['message' => 'Objectif global supprimé avec succès.']);
        }

        return redirect()->route('papas.show', $papa)->with('success', 'Objectif global supprimé avec succès.');
    }
}
