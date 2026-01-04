<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\ObjectifGlobal;
use App\Models\AxeStrategique;
use App\Models\ActionPrioritaire;
use App\Models\Activite;
use App\Models\Tache;
use App\Models\Kpi;
use App\Models\Papa;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:documents.view')->only(['index', 'show', 'download']);
        $this->middleware('permission:documents.create')->only(['create', 'store', 'upload']);
        $this->middleware('permission:documents.edit')->only(['edit', 'update']);
        $this->middleware('permission:documents.delete')->only(['destroy']);
        $this->middleware('permission:documents.archive')->only(['archive', 'unarchive']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View|JsonResponse
    {
        $query = Document::with(['rattachable', 'auteur']);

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

        if ($request->filled('auteur_id')) {
            $query->where('auteur_id', $request->auteur_id);
        }

        if ($request->filled('categorie')) {
            $query->where('categorie', 'like', '%' . $request->categorie . '%');
        }

        // Exclure les documents archivés par défaut
        if (!$request->filled('include_archived')) {
            $query->whereNull('date_archivage');
        }

        $documents = $query->latest()->paginate(20);

        if ($request->wantsJson()) {
            return response()->json($documents);
        }

        // Données pour les filtres
        $types = ['rapport', 'decision', 'note', 'pv', 'arrete', 'resolution', 'document_financier', 'photo', 'scan', 'attestation', 'modele', 'rapport_genere', 'autre'];
        $statuts = ['brouillon', 'final', 'valide', 'archive'];
        $niveauxConfidentialite = ['public_interne', 'restreint', 'sensible', 'confidentiel'];
        $rattachableTypes = [
            'App\\Models\\Papa' => 'PAPA',
            'App\\Models\\ObjectifGlobal' => 'Objectif Global',
            'App\\Models\\AxeStrategique' => 'Axe Stratégique',
            'App\\Models\\ActionPrioritaire' => 'Action Prioritaire',
            'App\\Models\\Activite' => 'Activité',
            'App\\Models\\Tache' => 'Tâche',
            'App\\Models\\Kpi' => 'KPI',
            'App\\Models\\Preuve' => 'Preuve',
        ];
        $auteurs = User::all();

        return view('documents.index', compact('documents', 'types', 'statuts', 'niveauxConfidentialite', 'rattachableTypes', 'auteurs'));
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

        $types = ['rapport', 'decision', 'note', 'pv', 'arrete', 'resolution', 'document_financier', 'photo', 'scan', 'attestation', 'modele', 'rapport_genere', 'autre'];
        $statuts = ['brouillon', 'final', 'valide', 'archive'];
        $niveauxConfidentialite = ['public_interne', 'restreint', 'sensible', 'confidentiel'];

        return view('documents.create', compact('rattachable', 'rattachableType', 'types', 'statuts', 'niveauxConfidentialite'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'rattachable_type' => 'nullable|string|in:App\\Models\\Papa,App\\Models\\ObjectifGlobal,App\\Models\\AxeStrategique,App\\Models\\ActionPrioritaire,App\\Models\\Activite,App\\Models\\Tache,App\\Models\\Kpi,App\\Models\\Preuve',
            'rattachable_id' => 'nullable|integer|required_with:rattachable_type',
            'type' => 'required|in:rapport,decision,note,pv,arrete,resolution,document_financier,photo,scan,attestation,modele,rapport_genere,autre',
            'categorie' => 'nullable|string|max:255',
            'statut' => 'nullable|in:brouillon,final,valide,archive',
            'niveau_confidentialite' => 'nullable|in:public_interne,restreint,sensible,confidentiel',
            'fichier' => 'required|file|max:20480', // 20MB max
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

        // Gérer l'upload de fichier
        $file = $request->file('fichier');
        $filename = time() . '_' . Str::slug($validated['titre']) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('documents/ged', $filename, 'public');

        $document = Document::create([
            'titre' => $validated['titre'],
            'description' => $validated['description'] ?? null,
            'fichier_nom' => $file->getClientOriginalName(),
            'fichier_chemin' => $path,
            'fichier_type_mime' => $file->getMimeType(),
            'fichier_taille' => $file->getSize(),
            'extension' => $file->getClientOriginalExtension(),
            'rattachable_type' => $validated['rattachable_type'] ?? null,
            'rattachable_id' => $validated['rattachable_id'] ?? null,
            'type' => $validated['type'],
            'categorie' => $validated['categorie'] ?? null,
            'version' => '1.0',
            'statut' => $validated['statut'] ?? 'brouillon',
            'niveau_confidentialite' => $validated['niveau_confidentialite'] ?? 'public_interne',
            'auteur_id' => auth()->id(),
        ]);

        if ($request->wantsJson()) {
            return response()->json($document, 201);
        }

        return redirect()->route('documents.show', $document)
            ->with('success', 'Document créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Document $document): View|JsonResponse
    {
        $document->load(['rattachable', 'auteur']);

        if (request()->wantsJson()) {
            return response()->json($document);
        }

        return view('documents.show', compact('document'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Document $document): View
    {
        $document->load('rattachable');

        $types = ['rapport', 'decision', 'note', 'pv', 'arrete', 'resolution', 'document_financier', 'photo', 'scan', 'attestation', 'modele', 'rapport_genere', 'autre'];
        $statuts = ['brouillon', 'final', 'valide', 'archive'];
        $niveauxConfidentialite = ['public_interne', 'restreint', 'sensible', 'confidentiel'];

        return view('documents.edit', compact('document', 'types', 'statuts', 'niveauxConfidentialite'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Document $document): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:rapport,decision,note,pv,arrete,resolution,document_financier,photo,scan,attestation,modele,rapport_genere,autre',
            'categorie' => 'nullable|string|max:255',
            'statut' => 'nullable|in:brouillon,final,valide,archive',
            'niveau_confidentialite' => 'nullable|in:public_interne,restreint,sensible,confidentiel',
            'fichier' => 'nullable|file|max:20480',
        ]);

        // Gérer l'upload de nouveau fichier si présent
        if ($request->hasFile('fichier')) {
            // Supprimer l'ancien fichier
            if ($document->fichier_chemin) {
                Storage::disk('public')->delete($document->fichier_chemin);
            }

            $file = $request->file('fichier');
            $filename = time() . '_' . Str::slug($validated['titre']) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('documents/ged', $filename, 'public');

            $validated['fichier_nom'] = $file->getClientOriginalName();
            $validated['fichier_chemin'] = $path;
            $validated['fichier_type_mime'] = $file->getMimeType();
            $validated['fichier_taille'] = $file->getSize();
            $validated['extension'] = $file->getClientOriginalExtension();
            $validated['version'] = $this->incrementVersion($document->version);
        }

        $document->update($validated);

        if ($request->wantsJson()) {
            return response()->json($document);
        }

        return redirect()->route('documents.show', $document)
            ->with('success', 'Document mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Document $document): RedirectResponse|JsonResponse
    {
        // Supprimer le fichier physique
        if ($document->fichier_chemin) {
            Storage::disk('public')->delete($document->fichier_chemin);
        }

        $document->delete();

        if (request()->wantsJson()) {
            return response()->json(['message' => 'Document supprimé avec succès.']);
        }

        return redirect()->route('documents.index')
            ->with('success', 'Document supprimé avec succès.');
    }

    /**
     * Télécharger un document
     */
    public function download(Document $document)
    {
        if (!$document->fichier_chemin || !Storage::disk('public')->exists($document->fichier_chemin)) {
            abort(404, 'Fichier non trouvé.');
        }

        return Storage::disk('public')->download($document->fichier_chemin, $document->fichier_nom);
    }

    /**
     * Archiver un document
     */
    public function archive(Document $document): RedirectResponse|JsonResponse
    {
        $document->update([
            'statut' => 'archive',
            'date_archivage' => now(),
        ]);

        if (request()->wantsJson()) {
            return response()->json($document);
        }

        return redirect()->route('documents.show', $document)
            ->with('success', 'Document archivé avec succès.');
    }

    /**
     * Désarchiver un document
     */
    public function unarchive(Document $document): RedirectResponse|JsonResponse
    {
        $document->update([
            'statut' => 'final',
            'date_archivage' => null,
        ]);

        if (request()->wantsJson()) {
            return response()->json($document);
        }

        return redirect()->route('documents.show', $document)
            ->with('success', 'Document désarchivé avec succès.');
    }

    /**
     * Afficher le formulaire d'upload rapide
     */
    public function showUpload(): View
    {
        return view('documents.upload');
    }

    /**
     * Upload rapide de document
     */
    public function upload(Request $request): RedirectResponse|JsonResponse
    {
        // Si c'est une requête GET, afficher le formulaire
        if ($request->isMethod('get')) {
            return $this->showUpload();
        }

        $validated = $request->validate([
            'fichier' => 'required|file|max:20480',
            'rattachable_type' => 'nullable|string',
            'rattachable_id' => 'nullable|integer|required_with:rattachable_type',
            'type' => 'nullable|in:rapport,decision,note,pv,arrete,resolution,document_financier,photo,scan,attestation,modele,rapport_genere,autre',
        ]);

        $file = $request->file('fichier');
        $filename = time() . '_' . Str::slug($file->getClientOriginalName()) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('documents/ged', $filename, 'public');

        $document = Document::create([
            'titre' => $file->getClientOriginalName(),
            'fichier_nom' => $file->getClientOriginalName(),
            'fichier_chemin' => $path,
            'fichier_type_mime' => $file->getMimeType(),
            'fichier_taille' => $file->getSize(),
            'extension' => $file->getClientOriginalExtension(),
            'rattachable_type' => $validated['rattachable_type'] ?? null,
            'rattachable_id' => $validated['rattachable_id'] ?? null,
            'type' => $validated['type'] ?? 'autre',
            'statut' => 'brouillon',
            'niveau_confidentialite' => 'public_interne',
            'auteur_id' => auth()->id(),
        ]);

        if ($request->wantsJson()) {
            return response()->json($document, 201);
        }

        return redirect()->route('documents.show', $document)
            ->with('success', 'Document uploadé avec succès.');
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
            'App\\Models\\Preuve' => \App\Models\Preuve::class,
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

