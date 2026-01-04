<?php

namespace App\Http\Controllers;

use App\Models\ActionPrioritaire;
use App\Models\Activite;
use App\Services\AvancementService;
use App\Services\ConsolidationService;
use App\Services\FinanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActiviteController extends Controller
{
    public function __construct(
        protected AvancementService $avancementService,
        protected FinanceService $financeService,
        protected ConsolidationService $consolidationService
    ) {
        $this->authorizeResource(Activite::class, 'activite');
        $this->middleware('permission:activites.view')->only(['index', 'show']);
        $this->middleware('permission:activites.create')->only(['create', 'store']);
        $this->middleware('permission:activites.edit')->only(['edit', 'update']);
        $this->middleware('permission:activites.delete')->only(['destroy']);
        $this->middleware('permission:activites.chiffrer')->only(['updateFinance']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        $query = Activite::with(['actionPrioritaire', 'direction', 'responsableOperationnel', 'taches']);

        if ($request->filled('action_prioritaire_id')) {
            $query->where('action_prioritaire_id', $request->action_prioritaire_id);
        }

        if ($request->filled('direction_id')) {
            $query->where('direction_id', $request->direction_id);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $activites = $query->latest()->paginate(20);

        if ($request->wantsJson()) {
            return response()->json($activites);
        }

        return view('activites.index', compact('activites'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $actionPrioritaire = null;
        if ($request->filled('action_prioritaire_id')) {
            $actionPrioritaire = ActionPrioritaire::findOrFail($request->action_prioritaire_id);
        }

        return view('activites.create', compact('actionPrioritaire'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'action_prioritaire_id' => 'required|exists:actions_prioritaires,id',
            'direction_id' => 'required|exists:structures,id',
            'intitule' => 'required|string|max:255',
            'description' => 'nullable|string',
            'responsable_operationnel_id' => 'nullable|exists:users,id',
            'date_debut_prevu' => 'nullable|date',
            'date_fin_prevu' => 'nullable|date|after_or_equal:date_debut_prevu',
            'duree_estimee_jours' => 'nullable|integer|min:1',
            'priorite' => 'nullable|in:elevee,moyenne,faible',
            // Chiffrage financier
            'cout_estime_total' => 'nullable|numeric|min:0',
            'devise' => 'nullable|string|max:3',
            'source_financement' => 'nullable|in:budget_communautaire,partenaire,financement_mixte,autre',
            'source_financement_detail' => 'nullable|string|max:255',
            'exercice_budgetaire' => 'nullable|integer',
            'justification_non_chiffrage' => 'nullable|string',
        ]);

        $activite = Activite::create([
            ...$validated,
            'statut' => 'non_demarree',
            'avancement_physique' => 0,
            'taux_execution_financiere' => 0,
            'devise' => $validated['devise'] ?? 'XOF',
        ]);

        // Consolider l'action prioritaire
        if ($activite->actionPrioritaire) {
            $this->avancementService->consoliderActionPrioritaire($activite->actionPrioritaire);
            $this->financeService->consoliderActionPrioritaire($activite->actionPrioritaire);
        }

        if ($request->wantsJson()) {
            return response()->json($activite, 201);
        }

        return redirect()->route('activites.show', $activite)->with('success', 'Activité créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Activite $activite): View|JsonResponse
    {
        $activite->load([
            'actionPrioritaire.axeStrategique.objectifGlobal',
            'direction',
            'responsableOperationnel',
            'taches.sousTaches',
            'kpis',
            'documents',
            'preuves',
        ]);

        if ($request->wantsJson()) {
            return response()->json($activite);
        }

        return view('activites.show', compact('activite'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Activite $activite): View
    {
        $activite->load(['actionPrioritaire', 'direction']);
        return view('activites.edit', compact('activite'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Activite $activite): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'intitule' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'responsable_operationnel_id' => 'nullable|exists:users,id',
            'date_debut_prevu' => 'nullable|date',
            'date_fin_prevu' => 'nullable|date|after_or_equal:date_debut_prevu',
            'duree_estimee_jours' => 'nullable|integer|min:1',
            'priorite' => 'nullable|in:elevee,moyenne,faible',
        ]);

        $activite->update($validated);

        // Consolider
        if ($activite->actionPrioritaire) {
            $this->avancementService->consoliderActionPrioritaire($activite->actionPrioritaire);
        }

        if ($request->wantsJson()) {
            return response()->json($activite);
        }

        return redirect()->route('activites.show', $activite)->with('success', 'Activité mise à jour avec succès.');
    }

    /**
     * Mettre à jour le chiffrage financier d'une activité
     */
    public function updateFinance(Request $request, Activite $activite): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'cout_estime_total' => 'nullable|numeric|min:0',
            'devise' => 'nullable|string|max:3',
            'source_financement' => 'nullable|in:budget_communautaire,partenaire,financement_mixte,autre',
            'source_financement_detail' => 'nullable|string|max:255',
            'exercice_budgetaire' => 'nullable|integer',
            'budget_personnel' => 'nullable|numeric|min:0',
            'budget_fonctionnement' => 'nullable|numeric|min:0',
            'budget_investissement' => 'nullable|numeric|min:0',
            'budget_prestations' => 'nullable|numeric|min:0',
            'budget_autres' => 'nullable|numeric|min:0',
            'montant_engage' => 'nullable|numeric|min:0',
            'montant_realise' => 'nullable|numeric|min:0',
            'justification_non_chiffrage' => 'nullable|string',
        ]);

        $activite->update($validated);

        // Consolider les finances
        $this->financeService->consoliderActivite($activite);
        if ($activite->actionPrioritaire) {
            $this->financeService->consoliderActionPrioritaire($activite->actionPrioritaire);
        }

        if ($request->wantsJson()) {
            return response()->json($activite);
        }

        return back()->with('success', 'Chiffrage financier mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Activite $activite): RedirectResponse|JsonResponse
    {
        $actionPrioritaire = $activite->actionPrioritaire;
        $activite->delete();

        // Consolider l'action prioritaire
        if ($actionPrioritaire) {
            $this->avancementService->consoliderActionPrioritaire($actionPrioritaire);
            $this->financeService->consoliderActionPrioritaire($actionPrioritaire);
        }

        if (request()->wantsJson()) {
            return response()->json(['message' => 'Activité supprimée avec succès.']);
        }

        return redirect()->route('actions-prioritaires.show', $actionPrioritaire)->with('success', 'Activité supprimée avec succès.');
    }
}
