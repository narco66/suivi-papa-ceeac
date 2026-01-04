<?php

use App\Http\Controllers\ActionPrioritaireController;
use App\Http\Controllers\ActiviteController;
use App\Http\Controllers\AlerteController;
use App\Http\Controllers\AxeStrategiqueController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\KpiController;
use App\Http\Controllers\ObjectifGlobalController;
use App\Http\Controllers\PapaController;
use App\Http\Controllers\PreuveController;
use App\Http\Controllers\TacheController;
use App\Http\Controllers\ValidationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Ici sont définies les routes API pour l'application SUIVI-PAPA-CEEAC.
| Ces routes sont chargées par le RouteServiceProvider dans un groupe
| ayant le préfixe "api" et le middleware "api".
|
*/

Route::middleware('auth:sanctum')->group(function () {
    // Routes PAPA
    Route::apiResource('papas', PapaController::class);
    Route::post('papas/{papa}/validate', [PapaController::class, 'validatePapa'])->name('api.papas.validate');
    Route::post('papas/{papa}/lock', [PapaController::class, 'lock'])->name('api.papas.lock');
    Route::post('papas/{papa}/consolidate', [PapaController::class, 'consolidate'])->name('api.papas.consolidate');

    // Routes Objectifs Globaux
    Route::apiResource('objectifs-globaux', ObjectifGlobalController::class);

    // Routes Axes Stratégiques
    Route::apiResource('axes-strategiques', AxeStrategiqueController::class);

    // Routes Actions Prioritaires
    Route::apiResource('actions-prioritaires', ActionPrioritaireController::class);

    // Routes Activités
    Route::apiResource('activites', ActiviteController::class);
    Route::put('activites/{activite}/finance', [ActiviteController::class, 'updateFinance'])->name('api.activites.update-finance');

    // Routes Tâches
    Route::apiResource('taches', TacheController::class)->parameters(['taches' => 'tache']);
    Route::put('taches/{tache}/avancement', [TacheController::class, 'updateAvancement'])->name('api.taches.update-avancement');

    // Routes KPI
    Route::apiResource('kpis', KpiController::class);
    Route::post('kpis/{kpi}/update-valeur', [KpiController::class, 'updateValeur'])->name('api.kpis.update-valeur');

    // Routes Preuves
    Route::apiResource('preuves', PreuveController::class);
    Route::post('preuves/{preuve}/validate', [PreuveController::class, 'validatePreuve'])->name('api.preuves.validate');
    Route::post('preuves/{preuve}/reject', [PreuveController::class, 'rejectPreuve'])->name('api.preuves.reject');
    Route::post('preuves/{preuve}/mark-incomplete', [PreuveController::class, 'markAsIncomplete'])->name('api.preuves.mark-incomplete');

    // Routes Documents/GED
    Route::apiResource('documents', DocumentController::class);
    Route::get('documents/{document}/download', [DocumentController::class, 'download'])->name('api.documents.download');
    Route::post('documents/{document}/archive', [DocumentController::class, 'archive'])->name('api.documents.archive');
    Route::post('documents/{document}/unarchive', [DocumentController::class, 'unarchive'])->name('api.documents.unarchive');
    Route::post('documents/upload', [DocumentController::class, 'upload'])->name('api.documents.upload');

    // Routes Validations
    Route::apiResource('validations', ValidationController::class)->except(['edit', 'update', 'destroy']);
    Route::get('validations/{validation}/perform', [ValidationController::class, 'perform'])->name('api.validations.perform');
    Route::post('validations/{validation}/approve', [ValidationController::class, 'approve'])->name('api.validations.approve');
    Route::post('validations/{validation}/reject', [ValidationController::class, 'reject'])->name('api.validations.reject');
    Route::post('validations/{validation}/request-completion', [ValidationController::class, 'requestCompletion'])->name('api.validations.request-completion');

    // Routes Alertes
    Route::apiResource('alertes', AlerteController::class);
    Route::post('alertes/{alerte}/traiter', [AlerteController::class, 'traiter'])->name('api.alertes.traiter');
    Route::post('alertes/{alerte}/cloturer', [AlerteController::class, 'cloturer'])->name('api.alertes.cloturer');
    Route::post('alertes/{alerte}/escalader', [AlerteController::class, 'escalader'])->name('api.alertes.escalader');
    Route::post('alertes/{alerte}/notifier', [AlerteController::class, 'notifier'])->name('api.alertes.notifier');
});


