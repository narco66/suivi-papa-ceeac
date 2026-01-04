<?php

namespace App\Http\Controllers;

use App\Models\Activite;
use App\Models\Tache;
use App\Services\AvancementService;
use App\Services\ConsolidationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TacheController extends Controller
{
    public function __construct(
        protected AvancementService $avancementService,
        protected ConsolidationService $consolidationService
    ) {
        $this->authorizeResource(Tache::class, 'tache');
        $this->middleware('permission:taches.view')->only(['index', 'show']);
        $this->middleware('permission:taches.create')->only(['create', 'store']);
        $this->middleware('permission:taches.edit')->only(['edit', 'update']);
        $this->middleware('permission:taches.delete')->only(['destroy']);
        $this->middleware('permission:taches.update-avancement')->only(['updateAvancement']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        $query = Tache::with(['activite', 'responsable', 'direction']);

        if ($request->filled('activite_id')) {
            $query->where('activite_id', $request->activite_id);
        }

        if ($request->filled('responsable_id')) {
            $query->where('responsable_id', $request->responsable_id);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $taches = $query->latest()->paginate(20);

        if ($request->wantsJson()) {
            return response()->json($taches);
        }

        return view('taches.index', compact('taches'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $activite = null;
        if ($request->filled('activite_id')) {
            $activite = Activite::findOrFail($request->activite_id);
        }

        return view('taches.create', compact('activite'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'activite_id' => 'required|exists:activites,id',
            'tache_parent_id' => 'nullable|exists:taches,id',
            'intitule' => 'required|string|max:255',
            'description' => 'nullable|string',
            'responsable_id' => 'nullable|exists:users,id',
            'date_debut_prevu' => 'nullable|date',
            'date_fin_prevu' => 'nullable|date|after_or_equal:date_debut_prevu',
            'duree_estimee_jours' => 'nullable|integer|min:1',
            'priorite' => 'nullable|in:basse,moyenne,elevee',
        ]);

        $tache = Tache::create([
            ...$validated,
            'statut' => 'non_demarree',
            'avancement' => 0,
        ]);

        // Consolider l'activité parente
        if ($tache->activite) {
            $this->avancementService->consoliderActivite($tache->activite);
        }

        if ($request->wantsJson()) {
            return response()->json($tache, 201);
        }

        return redirect()->route('taches.show', $tache)->with('success', 'Tâche créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Tache $tache): View|JsonResponse
    {
        $tache->load(['activite', 'tacheParent', 'sousTaches', 'responsable', 'direction', 'documents', 'preuves']);

        if ($request->wantsJson()) {
            return response()->json($tache);
        }

        return view('taches.show', compact('tache'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tache $tache): View
    {
        $tache->load(['activite']);
        return view('taches.edit', compact('tache'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tache $tache): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'intitule' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'responsable_id' => 'nullable|exists:users,id',
            'date_debut_prevu' => 'nullable|date',
            'date_fin_prevu' => 'nullable|date|after_or_equal:date_debut_prevu',
            'duree_estimee_jours' => 'nullable|integer|min:1',
            'priorite' => 'nullable|in:basse,moyenne,elevee',
            'statut' => 'nullable|in:non_demarree,en_cours,suspendue,achevee,annulee',
        ]);

        $tache->update($validated);

        // Consolider l'activité parente
        if ($tache->activite) {
            $this->avancementService->consoliderActivite($tache->activite);
        }

        if ($request->wantsJson()) {
            return response()->json($tache);
        }

        return redirect()->route('taches.show', $tache)->with('success', 'Tâche mise à jour avec succès.');
    }

    /**
     * Update l'avancement d'une tâche
     */
    public function updateAvancement(Request $request, Tache $tache): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'avancement' => 'required|numeric|min:0|max:100',
            'commentaire' => 'nullable|string',
        ]);

        $tache->update([
            'avancement' => round($validated['avancement'], 2),
            'commentaire' => $validated['commentaire'] ?? $tache->commentaire,
            'statut' => $validated['avancement'] >= 100 ? 'achevee' : ($validated['avancement'] > 0 ? 'en_cours' : 'non_demarree'),
        ]);

        // Consolider la tâche si elle a des sous-tâches
        if ($tache->sousTaches()->exists()) {
            $this->avancementService->consoliderTache($tache);
        }

        // Consolider l'activité parente
        if ($tache->activite) {
            $this->avancementService->consoliderActivite($tache->activite);
            // Remonter jusqu'au PAPA si nécessaire
            $activite = $tache->activite->load('actionPrioritaire.axeStrategique.objectifGlobal.papa');
            if ($activite->actionPrioritaire?->axeStrategique?->objectifGlobal?->papa) {
                $papa = $activite->actionPrioritaire->axeStrategique->objectifGlobal->papa;
                $this->consolidationService->consoliderAvancement($papa);
            }
        }

        if ($request->wantsJson()) {
            return response()->json($tache);
        }

        return back()->with('success', 'Avancement mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tache $tache): RedirectResponse|JsonResponse
    {
        $activite = $tache->activite;
        $tache->delete();

        // Consolider l'activité parente
        if ($activite) {
            $this->avancementService->consoliderActivite($activite);
        }

        if (request()->wantsJson()) {
            return response()->json(['message' => 'Tâche supprimée avec succès.']);
        }

        return redirect()->route('activites.show', $activite)->with('success', 'Tâche supprimée avec succès.');
    }
}
