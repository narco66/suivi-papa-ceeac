<?php

use App\Http\Controllers\ActionPrioritaireController;
use App\Http\Controllers\ActiviteController;
use App\Http\Controllers\AlerteController;
use App\Http\Controllers\AxeStrategiqueController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\KpiController;
use App\Http\Controllers\ObjectifGlobalController;
use App\Http\Controllers\PapaController;
use App\Http\Controllers\PreuveController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TacheController;
use App\Http\Controllers\ValidationController;
use App\Models\ActionPrioritaire;
use App\Models\Activite;
use App\Models\Alerte;
use App\Models\AxeStrategique;
use App\Models\Kpi;
use App\Models\ObjectifGlobal;
use App\Models\Papa;
use App\Models\Tache;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Routes PAPA
    Route::resource('papas', PapaController::class);
    Route::post('papas/{papa}/validate', [PapaController::class, 'validatePapa'])->name('papas.validate');
    Route::post('papas/{papa}/lock', [PapaController::class, 'lock'])->name('papas.lock');
    Route::post('papas/{papa}/consolidate', [PapaController::class, 'consolidate'])->name('papas.consolidate');

    // Routes Objectifs Globaux
    Route::resource('objectifs-globaux', ObjectifGlobalController::class)
        ->parameters(['objectifs-globaux' => 'objectif_global']);

    // Routes Axes Stratégiques
    Route::resource('axes-strategiques', AxeStrategiqueController::class)
        ->parameters(['axes-strategiques' => 'axe_strategique']);

    // Routes Actions Prioritaires
    Route::resource('actions-prioritaires', ActionPrioritaireController::class)
        ->parameters(['actions-prioritaires' => 'action_prioritaire']);

    // Routes Activités
    Route::resource('activites', ActiviteController::class);
    Route::put('activites/{activite}/finance', [ActiviteController::class, 'updateFinance'])->name('activites.update-finance');

    // Routes Tâches
    Route::resource('taches', TacheController::class)->parameters(['taches' => 'tache']);
    Route::put('taches/{tache}/avancement', [TacheController::class, 'updateAvancement'])->name('taches.update-avancement');

    // Routes KPI
    Route::resource('kpis', KpiController::class);
    Route::post('kpis/{kpi}/update-valeur', [KpiController::class, 'updateValeur'])->name('kpis.update-valeur');

    // Routes Preuves
    Route::resource('preuves', PreuveController::class)
        ->parameters(['preuves' => 'preuve']);
    Route::post('preuves/{preuve}/validate', [PreuveController::class, 'validatePreuve'])->name('preuves.validate');
    Route::post('preuves/{preuve}/reject', [PreuveController::class, 'rejectPreuve'])->name('preuves.reject');
    Route::post('preuves/{preuve}/mark-incomplete', [PreuveController::class, 'markAsIncomplete'])->name('preuves.mark-incomplete');

    // Routes Documents/GED
    Route::get('documents/upload', [DocumentController::class, 'showUpload'])->name('documents.upload');
    Route::post('documents/upload', [DocumentController::class, 'upload'])->name('documents.upload.store');
    Route::resource('documents', DocumentController::class);
    Route::get('documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::post('documents/{document}/archive', [DocumentController::class, 'archive'])->name('documents.archive');
    Route::post('documents/{document}/unarchive', [DocumentController::class, 'unarchive'])->name('documents.unarchive');

    // Routes Validations
    Route::resource('validations', ValidationController::class)->except(['edit', 'update', 'destroy']);
    Route::get('validations/{validation}/perform', [ValidationController::class, 'perform'])->name('validations.perform');
    Route::post('validations/{validation}/approve', [ValidationController::class, 'approve'])->name('validations.approve');
    Route::post('validations/{validation}/reject', [ValidationController::class, 'reject'])->name('validations.reject');
    Route::post('validations/{validation}/request-completion', [ValidationController::class, 'requestCompletion'])->name('validations.request-completion');

    // Routes Alertes
    Route::resource('alertes', AlerteController::class);
    Route::post('alertes/{alerte}/traiter', [AlerteController::class, 'traiter'])->name('alertes.traiter');
    Route::post('alertes/{alerte}/cloturer', [AlerteController::class, 'cloturer'])->name('alertes.cloturer');
    Route::post('alertes/{alerte}/escalader', [AlerteController::class, 'escalader'])->name('alertes.escalader');
    Route::post('alertes/{alerte}/notifier', [AlerteController::class, 'notifier'])->name('alertes.notifier');

    // Routes Tableaux de Bord
    Route::get('dashboard/strategic', [DashboardController::class, 'strategic'])->name('dashboard.strategic');
    Route::get('dashboard/sectoral', [DashboardController::class, 'sectoral'])->name('dashboard.sectoral');
    Route::get('dashboard/administrative', [DashboardController::class, 'administrative'])->name('dashboard.administrative');
    Route::get('dashboard/operational', [DashboardController::class, 'operational'])->name('dashboard.operational');
    Route::get('dashboard/control', [DashboardController::class, 'control'])->name('dashboard.control');
    
    // Routes Dashboards Institutionnels
    Route::get('dashboard/presidence', function () {
        return view('dashboard.presidence');
    })->name('dashboard.presidence');
    
    Route::get('dashboard/sg', function () {
        return view('dashboard.sg');
    })->name('dashboard.sg');
    
    Route::get('dashboard/direction', function () {
        return view('dashboard.direction');
    })->name('dashboard.direction');
    
    Route::get('dashboard/audit', function () {
        return view('dashboard.audit');
    })->name('dashboard.audit');
    
    Route::get('dashboard/suivi-actions', function () {
        return view('dashboard.suivi-actions');
    })->name('dashboard.suivi-actions');
    
    Route::get('dashboard/gantt', function () {
        return view('dashboard.gantt');
    })->name('dashboard.gantt');

    Route::get('reporting', function () {
        $stats = [
            ['label' => 'PAPAs actifs', 'value' => Papa::where('statut', '!=', 'archive')->count()],
            ['label' => 'Objectifs globaux', 'value' => ObjectifGlobal::count()],
            ['label' => 'Axes stratégiques', 'value' => AxeStrategique::count()],
            ['label' => 'Actions prioritaires', 'value' => ActionPrioritaire::count()],
            ['label' => 'Activités', 'value' => Activite::count()],
            ['label' => 'Tâches', 'value' => Tache::count()],
            ['label' => 'KPI actifs', 'value' => Kpi::where('statut', 'actif')->count()],
            ['label' => 'Alertes non traitées', 'value' => Alerte::whereIn('statut', ['detectee', 'notifiee', 'analyse', 'escaladee'])->count()],
        ];

        $templates = [
            ['title' => 'Rapport stratégique global', 'level' => 'Présidence / Collège des Commissaires', 'details' => 'Synthèse PAPA, KPI stratégiques, alertes critiques, tableaux d\'avancement physique + financier.'],
            ['title' => 'Rapport sectoriel', 'level' => 'Commissaires & directions techniques', 'details' => 'Détail par axe, actions et directions associées, incluant coûts, KPI de réalisation et preuves validées.'],
            ['title' => 'Rapport administratif & financier', 'level' => 'Secrétariat Général & structures de contrôle', 'details' => 'État des activites chiffrées, exécution budgétaire, preuves financières et pièces GED référencées.'],
            ['title' => 'Rapport de conformité & pilotage', 'level' => 'Cabinet du Président & audit', 'details' => 'Alertes, validations, preuves critiques et suivi des réorientations / escalades.'],
        ];

        return view('reporting.index', compact('stats', 'templates'));
    })->name('reporting.index');
});

require __DIR__.'/auth.php';
