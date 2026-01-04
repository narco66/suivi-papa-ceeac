<?php

namespace App\Http\Controllers;

use App\Models\Validation;
use App\Models\ObjectifGlobal;
use App\Models\AxeStrategique;
use App\Models\ActionPrioritaire;
use App\Models\Activite;
use App\Models\Tache;
use App\Models\Kpi;
use App\Models\Papa;
use App\Models\Preuve;
use App\Models\User;
use App\Services\ValidationWorkflowService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ValidationController extends Controller
{
    public function __construct(protected ValidationWorkflowService $workflowService)
    {
        $this->middleware('permission:validations.view')->only(['index', 'show']);
        $this->middleware('permission:validations.create')->only(['create', 'store']);
        $this->middleware('permission:validations.perform')->only(['perform', 'validate', 'reject', 'requestCompletion']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        $query = Validation::with(['validable', 'validateur']);

        // Filtres
        if ($request->filled('decision')) {
            $query->where('decision', $request->decision);
        }

        if ($request->filled('niveau_validation')) {
            $query->where('niveau_validation', $request->niveau_validation);
        }

        if ($request->filled('validable_type')) {
            $query->where('validable_type', $request->validable_type);
        }

        if ($request->filled('validateur_id')) {
            $query->where('validateur_id', $request->validateur_id);
        }

        // Filtrer par validations en attente
        if ($request->filled('en_attente') && $request->en_attente) {
            $query->whereNull('decision')->orWhere('decision', 'a_completer');
        }

        $validations = $query->latest()->paginate(20);

        if ($request->wantsJson()) {
            return response()->json($validations);
        }

        // Données pour les filtres
        $decisions = ['valide', 'rejete', 'a_completer'];
        $niveauxValidation = ['operationnel', 'sectoriel', 'administratif', 'strategique', 'collegial'];
        $validatableTypes = [
            'App\\Models\\Papa' => 'PAPA',
            'App\\Models\\ObjectifGlobal' => 'Objectif Global',
            'App\\Models\\AxeStrategique' => 'Axe Stratégique',
            'App\\Models\\ActionPrioritaire' => 'Action Prioritaire',
            'App\\Models\\Activite' => 'Activité',
            'App\\Models\\Tache' => 'Tâche',
            'App\\Models\\Kpi' => 'KPI',
            'App\\Models\\Preuve' => 'Preuve',
        ];
        $validateurs = User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['Directeur', 'Commissaire', 'Secrétaire Général', 'Président', 'Vice-Président']);
        })->get();

        return view('validations.index', compact('validations', 'decisions', 'niveauxValidation', 'validatableTypes', 'validateurs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $validatable = null;
        $validatableType = $request->get('validable_type');
        $validatableId = $request->get('validable_id');

        if ($validatableType && $validatableId) {
            $modelClass = $this->getModelClass($validatableType);
            if ($modelClass) {
                $validatable = $modelClass::find($validatableId);
            }
        }

        $niveauxValidation = ['operationnel', 'sectoriel', 'administratif', 'strategique', 'collegial'];
        $validateurs = User::whereHas('roles', function ($q) {
            $q->whereIn('name', ['Directeur', 'Commissaire', 'Secrétaire Général', 'Président', 'Vice-Président']);
        })->get();

        return view('validations.create', compact('validatable', 'validatableType', 'niveauxValidation', 'validateurs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'validable_type' => 'required|string|in:App\\Models\\Papa,App\\Models\\ObjectifGlobal,App\\Models\\AxeStrategique,App\\Models\\ActionPrioritaire,App\\Models\\Activite,App\\Models\\Tache,App\\Models\\Kpi,App\\Models\\Preuve',
            'validable_id' => 'required|integer',
            'validateur_id' => 'required|exists:users,id',
            'niveau_validation' => 'required|in:operationnel,sectoriel,administratif,strategique,collegial',
            'ordre' => 'nullable|integer|min:0',
            'requis' => 'nullable|boolean',
        ]);

        // Vérifier que l'objet validable existe
        $modelClass = $this->getModelClass($validated['validable_type']);
        if (!$modelClass) {
            return back()->withErrors(['validable_type' => 'Type validable invalide.'])->withInput();
        }

        $validatable = $modelClass::find($validated['validable_id']);
        if (!$validatable) {
            return back()->withErrors(['validable_id' => 'L\'objet validable n\'existe pas.'])->withInput();
        }

        // Vérifier si une validation existe déjà pour ce validateur et cet objet
        $existing = Validation::where('validable_type', $validated['validable_type'])
            ->where('validable_id', $validated['validable_id'])
            ->where('validateur_id', $validated['validateur_id'])
            ->where('niveau_validation', $validated['niveau_validation'])
            ->first();

        if ($existing) {
            return back()->withErrors(['validateur_id' => 'Une validation existe déjà pour ce validateur et ce niveau.'])->withInput();
        }

        $validation = Validation::create([
            'validable_type' => $validated['validable_type'],
            'validable_id' => $validated['validable_id'],
            'validateur_id' => $validated['validateur_id'],
            'niveau_validation' => $validated['niveau_validation'],
            'ordre' => $validated['ordre'] ?? 0,
            'requis' => $validated['requis'] ?? true,
            'decision' => null, // En attente
        ]);

        if ($request->wantsJson()) {
            return response()->json($validation, 201);
        }

        return redirect()->route('validations.show', $validation)
            ->with('success', 'Validation créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Validation $validation): View|JsonResponse
    {
        $validation->load(['validable', 'validateur']);

        if (request()->wantsJson()) {
            return response()->json($validation);
        }

        return view('validations.show', compact('validation'));
    }

    /**
     * Afficher le formulaire pour effectuer une validation
     */
    public function perform(Validation $validation): View
    {
        $validation->load(['validable', 'validateur']);

        // Vérifier que l'utilisateur peut valider
        if ($validation->validateur_id !== auth()->id() && !auth()->user()->can('validations.perform-all')) {
            abort(403, 'Vous n\'êtes pas autorisé à effectuer cette validation.');
        }

        return view('validations.perform', compact('validation'));
    }

    /**
     * Valider un objet
     */
    public function approve(Request $request, Validation $validation): RedirectResponse|JsonResponse
    {
        // Vérifier que l'utilisateur peut valider
        if ($validation->validateur_id !== auth()->id() && !auth()->user()->can('validations.perform-all')) {
            abort(403, 'Vous n\'êtes pas autorisé à effectuer cette validation.');
        }

        $validated = $request->validate([
            'commentaire' => 'nullable|string|max:1000',
        ]);

        $validation->update([
            'decision' => 'valide',
            'commentaire' => $validated['commentaire'] ?? null,
        ]);

        $this->workflowService->processDecision($validation);

        if ($request->wantsJson()) {
            return response()->json($validation);
        }

        return redirect()->route('validations.show', $validation)
            ->with('success', 'Objet validé avec succès.');
    }

    /**
     * Rejeter un objet
     */
    public function reject(Request $request, Validation $validation): RedirectResponse|JsonResponse
    {
        // Vérifier que l'utilisateur peut valider
        if ($validation->validateur_id !== auth()->id() && !auth()->user()->can('validations.perform-all')) {
            abort(403, 'Vous n\'êtes pas autorisé à effectuer cette validation.');
        }

        $validated = $request->validate([
            'commentaire' => 'required|string|max:1000',
        ]);

        $validation->update([
            'decision' => 'rejete',
            'commentaire' => $validated['commentaire'],
        ]);

        $this->workflowService->processDecision($validation);

        if ($request->wantsJson()) {
            return response()->json($validation);
        }

        return redirect()->route('validations.show', $validation)
            ->with('success', 'Validation rejetée.');
    }

    /**
     * Demander des compléments
     */
    public function requestCompletion(Request $request, Validation $validation): RedirectResponse|JsonResponse
    {
        // Vérifier que l'utilisateur peut valider
        if ($validation->validateur_id !== auth()->id() && !auth()->user()->can('validations.perform-all')) {
            abort(403, 'Vous n\'êtes pas autorisé à effectuer cette validation.');
        }

        $validated = $request->validate([
            'commentaire' => 'required|string|max:1000',
        ]);

        $validation->update([
            'decision' => 'a_completer',
            'commentaire' => $validated['commentaire'],
        ]);

        $this->workflowService->processDecision($validation);

        if ($request->wantsJson()) {
            return response()->json($validation);
        }

        return redirect()->route('validations.show', $validation)
            ->with('success', 'Compléments demandés.');
    }

    /**
     * Obtenir la classe du modèle à partir du type
     */
    private function getModelClass(string $type): ?string
    {
        $models = [
            'App\\Models\\Papa' => Papa::class,
            'App\\Models\\ObjectifGlobal' => ObjectifGlobal::class,
            'App\\Models\\AxeStrategique' => AxeStrategique::class,
            'App\\Models\\ActionPrioritaire' => ActionPrioritaire::class,
            'App\\Models\\Activite' => Activite::class,
            'App\\Models\\Tache' => Tache::class,
            'App\\Models\\Kpi' => Kpi::class,
            'App\\Models\\Preuve' => Preuve::class,
        ];

        return $models[$type] ?? null;
    }
}
