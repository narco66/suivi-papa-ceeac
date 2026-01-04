<?php

namespace App\Http\Controllers;

use App\Models\Preuve;
use App\Models\Document;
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
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PreuveController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:preuves.view')->only(['index', 'show']);
        $this->middleware('permission:preuves.create')->only(['create', 'store']);
        $this->middleware('permission:preuves.edit')->only(['edit', 'update']);
        $this->middleware('permission:preuves.delete')->only(['destroy']);
        $this->middleware('permission:preuves.validate')->only(['validatePreuve', 'rejectPreuve']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        $query = Preuve::with(['rattachable', 'document', 'auteurDepot', 'validateur']);

        // Filtres
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->filled('niveau_confidentialite')) {
            $query->where('niveau_confidentialite', $request->niveau_confidentialite);
        }

        if ($request->filled('rattachable_type')) {
            $query->where('rattachable_type', $request->rattachable_type);
        }

        if ($request->filled('auteur_depot_id')) {
            $query->where('auteur_depot_id', $request->auteur_depot_id);
        }

        $preuves = $query->latest()->paginate(20);

        if ($request->wantsJson()) {
            return response()->json($preuves);
        }

        // Données pour les filtres
        $types = ['rapport_technique', 'rapport_institutionnel', 'decision', 'note', 'pv', 'arrete', 'resolution', 'document_financier', 'photo', 'scan', 'attestation', 'lien_officiel', 'donnee_chiffree', 'autre'];
        $statuts = ['soumise', 'a_completer', 'validee', 'rejetee'];
        $niveauxConfidentialite = ['public_interne', 'restreint', 'sensible', 'confidentiel'];
        $rattachableTypes = [
            'App\\Models\\ObjectifGlobal' => 'Objectif Global',
            'App\\Models\\AxeStrategique' => 'Axe Stratégique',
            'App\\Models\\ActionPrioritaire' => 'Action Prioritaire',
            'App\\Models\\Activite' => 'Activité',
            'App\\Models\\Tache' => 'Tâche',
            'App\\Models\\Kpi' => 'KPI',
        ];
        $auteurs = User::all();

        return view('preuves.index', compact('preuves', 'types', 'statuts', 'niveauxConfidentialite', 'rattachableTypes', 'auteurs'));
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

        $types = ['rapport_technique', 'rapport_institutionnel', 'decision', 'note', 'pv', 'arrete', 'resolution', 'document_financier', 'photo', 'scan', 'attestation', 'lien_officiel', 'donnee_chiffree', 'autre'];
        $niveauxConfidentialite = ['public_interne', 'restreint', 'sensible', 'confidentiel'];

        return view('preuves.create', compact('rattachable', 'rattachableType', 'types', 'niveauxConfidentialite'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'intitule' => 'required|string|max:255',
            'description' => 'nullable|string',
            'rattachable_type' => 'required|string|in:App\\Models\\ObjectifGlobal,App\\Models\\AxeStrategique,App\\Models\\ActionPrioritaire,App\\Models\\Activite,App\\Models\\Tache,App\\Models\\Kpi',
            'rattachable_id' => 'required|integer',
            'type' => 'required|in:rapport_technique,rapport_institutionnel,decision,note,pv,arrete,resolution,document_financier,photo,scan,attestation,lien_officiel,donnee_chiffree,autre',
            'niveau_confidentialite' => 'nullable|in:public_interne,restreint,sensible,confidentiel',
            'document_file' => 'nullable|file|max:10240', // 10MB max
            'lien_externe' => 'nullable|url|max:500',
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

        $document = null;
        
        // Gérer l'upload de fichier si présent
        if ($request->hasFile('document_file')) {
            $file = $request->file('document_file');
            $filename = time() . '_' . Str::slug($validated['intitule']) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('documents/preuves', $filename, 'public');

            $document = Document::create([
                'titre' => $validated['intitule'],
                'description' => $validated['description'] ?? null,
                'fichier_nom' => $file->getClientOriginalName(),
                'fichier_chemin' => $path,
                'fichier_type_mime' => $file->getMimeType(),
                'fichier_taille' => $file->getSize(),
                'extension' => $file->getClientOriginalExtension(),
                'rattachable_type' => $validated['rattachable_type'],
                'rattachable_id' => $validated['rattachable_id'],
                'type' => 'preuve',
                'categorie' => $validated['type'],
                'niveau_confidentialite' => $validated['niveau_confidentialite'] ?? 'public_interne',
                'auteur_id' => auth()->id(),
                'statut' => 'brouillon',
            ]);
        } elseif ($request->filled('lien_externe')) {
            // Créer un document virtuel pour un lien externe
            $document = Document::create([
                'titre' => $validated['intitule'],
                'description' => $validated['description'] ?? 'Lien externe: ' . $validated['lien_externe'],
                'rattachable_type' => $validated['rattachable_type'],
                'rattachable_id' => $validated['rattachable_id'],
                'type' => 'preuve',
                'categorie' => $validated['type'],
                'niveau_confidentialite' => $validated['niveau_confidentialite'] ?? 'public_interne',
                'auteur_id' => auth()->id(),
                'statut' => 'brouillon',
                'metadata' => ['lien_externe' => $validated['lien_externe']],
            ]);
        }

        $preuve = Preuve::create([
            'intitule' => $validated['intitule'],
            'description' => $validated['description'] ?? null,
            'rattachable_type' => $validated['rattachable_type'],
            'rattachable_id' => $validated['rattachable_id'],
            'type' => $validated['type'],
            'document_id' => $document?->id,
            'auteur_depot_id' => auth()->id(),
            'statut' => 'soumise',
            'niveau_confidentialite' => $validated['niveau_confidentialite'] ?? 'public_interne',
            'version' => '1.0',
        ]);

        if ($request->wantsJson()) {
            return response()->json($preuve, 201);
        }

        return redirect()->route('preuves.show', $preuve)
            ->with('success', 'Preuve créée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Preuve $preuve): View|JsonResponse
    {
        $preuve->load(['rattachable', 'document', 'auteurDepot', 'validateur']);

        if (request()->wantsJson()) {
            return response()->json($preuve);
        }

        return view('preuves.show', compact('preuve'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Preuve $preuve): View
    {
        $preuve->load('rattachable');

        $types = ['rapport_technique', 'rapport_institutionnel', 'decision', 'note', 'pv', 'arrete', 'resolution', 'document_financier', 'photo', 'scan', 'attestation', 'lien_officiel', 'donnee_chiffree', 'autre'];
        $niveauxConfidentialite = ['public_interne', 'restreint', 'sensible', 'confidentiel'];

        return view('preuves.edit', compact('preuve', 'types', 'niveauxConfidentialite'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Preuve $preuve): RedirectResponse|JsonResponse
    {
        // Ne pas permettre la modification si la preuve est validée
        if ($preuve->statut === 'validee' && !auth()->user()->can('preuves.validate')) {
            return back()->withErrors(['statut' => 'Une preuve validée ne peut pas être modifiée.']);
        }

        $validated = $request->validate([
            'intitule' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:rapport_technique,rapport_institutionnel,decision,note,pv,arrete,resolution,document_financier,photo,scan,attestation,lien_officiel,donnee_chiffree,autre',
            'niveau_confidentialite' => 'nullable|in:public_interne,restreint,sensible,confidentiel',
            'document_file' => 'nullable|file|max:10240',
            'lien_externe' => 'nullable|url|max:500',
        ]);

        // Gérer l'upload de nouveau fichier si présent
        if ($request->hasFile('document_file')) {
            // Supprimer l'ancien document si existe
            if ($preuve->document) {
                Storage::disk('public')->delete($preuve->document->fichier_chemin);
                $preuve->document->delete();
            }

            $file = $request->file('document_file');
            $filename = time() . '_' . Str::slug($validated['intitule']) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('documents/preuves', $filename, 'public');

            $document = Document::create([
                'titre' => $validated['intitule'],
                'description' => $validated['description'] ?? null,
                'fichier_nom' => $file->getClientOriginalName(),
                'fichier_chemin' => $path,
                'fichier_type_mime' => $file->getMimeType(),
                'fichier_taille' => $file->getSize(),
                'extension' => $file->getClientOriginalExtension(),
                'rattachable_type' => $preuve->rattachable_type,
                'rattachable_id' => $preuve->rattachable_id,
                'type' => 'preuve',
                'categorie' => $validated['type'],
                'niveau_confidentialite' => $validated['niveau_confidentialite'] ?? $preuve->niveau_confidentialite,
                'auteur_id' => auth()->id(),
                'statut' => 'actif',
            ]);

            $validated['document_id'] = $document->id;
            $validated['version'] = $this->incrementVersion($preuve->version);
        }

        $preuve->update($validated);

        if ($request->wantsJson()) {
            return response()->json($preuve);
        }

        return redirect()->route('preuves.show', $preuve)
            ->with('success', 'Preuve mise à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Preuve $preuve): RedirectResponse|JsonResponse
    {
        // Ne pas permettre la suppression si la preuve est validée
        if ($preuve->statut === 'validee' && !auth()->user()->can('preuves.validate')) {
            return back()->withErrors(['statut' => 'Une preuve validée ne peut pas être supprimée.']);
        }

        // Supprimer le document associé
        if ($preuve->document) {
            Storage::disk('public')->delete($preuve->document->fichier_chemin);
            $preuve->document->delete();
        }

        $preuve->delete();

        if (request()->wantsJson()) {
            return response()->json(['message' => 'Preuve supprimée avec succès.']);
        }

        return redirect()->route('preuves.index')
            ->with('success', 'Preuve supprimée avec succès.');
    }

    /**
     * Valider une preuve
     */
    public function validatePreuve(Request $request, Preuve $preuve): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'commentaire_validation' => 'nullable|string|max:1000',
        ]);

        $preuve->update([
            'statut' => 'validee',
            'validateur_id' => auth()->id(),
            'date_validation' => now(),
            'commentaire_validation' => $validated['commentaire_validation'] ?? null,
        ]);

        if ($request->wantsJson()) {
            return response()->json($preuve);
        }

        return redirect()->route('preuves.show', $preuve)
            ->with('success', 'Preuve validée avec succès.');
    }

    /**
     * Rejeter une preuve
     */
    public function rejectPreuve(Request $request, Preuve $preuve): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'commentaire_validation' => 'required|string|max:1000',
        ]);

        $preuve->update([
            'statut' => 'rejetee',
            'validateur_id' => auth()->id(),
            'date_validation' => now(),
            'commentaire_validation' => $validated['commentaire_validation'],
        ]);

        if ($request->wantsJson()) {
            return response()->json($preuve);
        }

        return redirect()->route('preuves.show', $preuve)
            ->with('success', 'Preuve rejetée.');
    }

    /**
     * Marquer une preuve comme "à compléter"
     */
    public function markAsIncomplete(Request $request, Preuve $preuve): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'commentaire_validation' => 'required|string|max:1000',
        ]);

        $preuve->update([
            'statut' => 'a_completer',
            'validateur_id' => auth()->id(),
            'commentaire_validation' => $validated['commentaire_validation'],
        ]);

        if ($request->wantsJson()) {
            return response()->json($preuve);
        }

        return redirect()->route('preuves.show', $preuve)
            ->with('success', 'Preuve marquée comme "à compléter".');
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
     * Incrémenter la version
     */
    private function incrementVersion(string $version): string
    {
        $parts = explode('.', $version);
        $minor = (int) ($parts[1] ?? 0);
        return ($parts[0] ?? '1') . '.' . ($minor + 1);
    }
}


