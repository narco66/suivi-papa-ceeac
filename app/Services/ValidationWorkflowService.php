<?php

namespace App\Services;

use App\Models\ActionPrioritaire;
use App\Models\AxeStrategique;
use App\Models\Activite;
use App\Models\ObjectifGlobal;
use App\Models\Papa;
use App\Models\Validation;
use App\Services\ConsolidationService;
use Illuminate\Database\Eloquent\Model;

class ValidationWorkflowService
{
    public function __construct(protected ConsolidationService $consolidationService)
    {
    }

    /**
     * Traite une décision de validation et met à jour les statuts parents
     */
    public function processDecision(Validation $validation): void
    {
        $validation->refresh();

        $validable = $validation->validable;
        if (!$validable) {
            return;
        }

        if ($validation->decision === 'valide') {
            $this->markValidated($validable);
        } elseif ($validation->decision === 'rejete') {
            $this->markRejected($validable);
        } elseif ($validation->decision === 'a_completer') {
            $this->markPending($validable);
        }

        $papa = $this->resolvePapa($validable);
        if ($papa) {
            $this->consolidationService->consoliderAvancement($papa);
            $this->checkPapaValidationPipeline($papa);
        }
    }

    protected function markValidated(Model $model): void
    {
        match (get_class($model)) {
            Papa::class => $this->updateModel($model, ['statut' => 'valide', 'date_validation' => now()]),
            ObjectifGlobal::class => $this->updateModel($model, ['statut' => 'valide']),
            AxeStrategique::class => $this->updateModel($model, ['statut' => 'valide']),
            ActionPrioritaire::class => $this->updateModel($model, ['statut' => 'validee']),
            Activite::class => $this->updateModel($model, ['statut' => $this->defaultActiviteStatus($model)]),
            default => null,
        };
    }

    protected function markRejected(Model $model): void
    {
        if ($model instanceof ActionPrioritaire) {
            $this->updateModel($model, ['statut' => 'suspendue']);
        } elseif ($model instanceof Activite) {
            $this->updateModel($model, ['statut' => 'en_cours']);
        }
    }

    protected function markPending(Model $model): void
    {
        if ($model instanceof ActionPrioritaire) {
            $this->updateModel($model, ['statut' => 'en_cours']);
        }
    }

    protected function checkPapaValidationPipeline(Papa $papa): void
    {
        $validations = Validation::where('validable_type', Papa::class)
            ->where('validable_id', $papa->id)
            ->where('requis', true)
            ->get();

        if ($validations->isEmpty()) {
            return;
        }

        if ($validations->contains(fn (Validation $v) => $v->decision !== 'valide')) {
            return;
        }

        if ($papa->statut !== 'valide') {
            $papa->update(['statut' => 'valide', 'date_validation' => now()]);
        }
    }

    protected function resolvePapa(Model $model): ?Papa
    {
        if ($model instanceof Papa) {
            return $model;
        }

        if (method_exists($model, 'papa')) {
            return $model->papa;
        }

        if ($model instanceof ObjectifGlobal) {
            return $model->papa;
        }

        if ($model instanceof AxeStrategique) {
            return $model->objectifGlobal?->papa;
        }

        if ($model instanceof ActionPrioritaire) {
            return $model->axeStrategique?->objectifGlobal?->papa;
        }

        if ($model instanceof Activite) {
            return $model->actionPrioritaire?->axeStrategique?->objectifGlobal?->papa;
        }

        return null;
    }

    protected function updateModel(Model $model, array $attributes): void
    {
        $model->update(array_filter($attributes, fn ($value) => $value !== null));
    }

    protected function defaultActiviteStatus(Activite $activite): string
    {
        return $activite->statut === 'achevee' ? 'achevee' : 'en_cours';
    }
}
