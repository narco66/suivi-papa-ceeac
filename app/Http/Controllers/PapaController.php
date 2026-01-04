<?php

namespace App\Http\Controllers;

use App\Models\Papa;
use App\Services\ConsolidationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PapaController extends Controller
{
    public function __construct(
        protected ConsolidationService $consolidationService
    ) {
        // Middleware d'autorisation basé sur les permissions
        $this->middleware('permission:papas.view')->only(['index', 'show']);
        $this->middleware('permission:papas.create')->only(['create', 'store']);
        $this->middleware('permission:papas.edit')->only(['edit', 'update']);
        $this->middleware('permission:papas.delete')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        $query = Papa::with(['createur', 'objectifsGlobaux'])->latest();

        // Filtres
        if ($request->filled('annee')) {
            $query->where('annee', $request->annee);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $papas = $query->paginate(15);

        if ($request->wantsJson()) {
            return response()->json($papas);
        }

        return view('papas.index', compact('papas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('papas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'annee' => 'required|integer|min:2020|max:2100',
            'version' => 'nullable|string|max:20',
            'intitule' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Vérifier unicité année/version
        $existing = Papa::where('annee', $validated['annee'])
            ->where('version', $validated['version'] ?? '0.1')
            ->first();

        if ($existing) {
            return back()->withErrors(['version' => 'Un PAPA avec cette année et version existe déjà.'])->withInput();
        }

        $papa = Papa::create([
            ...$validated,
            'version' => $validated['version'] ?? '0.1',
            'statut' => 'en_preparation',
            'createur_id' => auth()->id(),
        ]);

        if ($request->wantsJson()) {
            return response()->json($papa, 201);
        }

        return redirect()->route('papas.show', $papa)->with('success', 'PAPA créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Papa $papa): View|JsonResponse
    {
        $papa->load([
            'createur',
            'objectifsGlobaux.axesStrategiques.actionsPrioritaires.activites',
        ]);

        // Consolider les données si demandé
        if ($request->boolean('consolider')) {
            $this->consolidationService->consoliderPapaComplet($papa);
            $papa->refresh();
        }

        if ($request->wantsJson()) {
            return response()->json($papa);
        }

        return view('papas.show', compact('papa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Papa $papa): View
    {
        // Vérifier si le PAPA peut être modifié
        if (!$papa->canBeModified()) {
            abort(403, 'Ce PAPA est verrouillé et ne peut pas être modifié.');
        }

        return view('papas.edit', compact('papa'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Papa $papa): RedirectResponse|JsonResponse
    {
        if (!$papa->canBeModified()) {
            abort(403, 'Ce PAPA est verrouillé et ne peut pas être modifié.');
        }

        $validated = $request->validate([
            'intitule' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $papa->update($validated);

        if ($request->wantsJson()) {
            return response()->json($papa);
        }

        return redirect()->route('papas.show', $papa)->with('success', 'PAPA mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Papa $papa): RedirectResponse|JsonResponse
    {
        if (!$papa->canBeModified()) {
            abort(403, 'Ce PAPA est verrouillé et ne peut pas être supprimé.');
        }

        $papa->delete();

        if (request()->wantsJson()) {
            return response()->json(['message' => 'PAPA supprimé avec succès.']);
        }

        return redirect()->route('papas.index')->with('success', 'PAPA supprimé avec succès.');
    }

    /**
     * Valider un PAPA
     */
    public function validatePapa(Request $request, Papa $papa): RedirectResponse|JsonResponse
    {
        if (!auth()->user()->can('papas.validate')) {
            abort(403, 'Vous n\'avez pas la permission de valider un PAPA.');
        }

        $papa->update([
            'statut' => 'valide',
            'date_validation' => now(),
        ]);

        if ($request->wantsJson()) {
            return response()->json($papa);
        }

        return back()->with('success', 'PAPA validé avec succès.');
    }

    /**
     * Verrouiller un PAPA
     */
    public function lock(Request $request, Papa $papa): RedirectResponse|JsonResponse
    {
        if (!auth()->user()->can('papas.lock')) {
            abort(403, 'Vous n\'avez pas la permission de verrouiller un PAPA.');
        }

        if ($papa->statut !== 'valide') {
            abort(403, 'Seul un PAPA validé peut être verrouillé.');
        }

        $papa->update([
            'statut' => 'verrouille',
            'date_verrouillage' => now(),
        ]);

        if ($request->wantsJson()) {
            return response()->json($papa);
        }

        return back()->with('success', 'PAPA verrouillé avec succès.');
    }

    /**
     * Consolider un PAPA (physique + financier)
     */
    public function consolidate(Request $request, Papa $papa): RedirectResponse|JsonResponse
    {
        $resultat = $this->consolidationService->consoliderPapaComplet($papa);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Consolidation effectuée avec succès.',
                'resultat' => $resultat,
            ]);
        }

        return back()->with('success', 'Consolidation effectuée avec succès.');
    }
}

