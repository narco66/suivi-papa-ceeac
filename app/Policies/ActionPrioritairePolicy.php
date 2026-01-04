<?php

namespace App\Policies;

use App\Models\ActionPrioritaire;
use App\Models\AxeStrategique;
use App\Models\Structure;
use App\Models\User;
use App\Policies\Concerns\StructureScope;

class ActionPrioritairePolicy
{
    use StructureScope;

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, ActionPrioritaire $action): bool
    {
        return $this->isInStructureScope($user, $this->resolveStructure($action));
    }

    public function create(User $user): bool
    {
        return $this->isInStructureScope($user, $this->resolveStructureFromRequest());
    }

    public function update(User $user, ActionPrioritaire $action): bool
    {
        return $this->isInStructureScope($user, $this->resolveStructure($action));
    }

    public function delete(User $user, ActionPrioritaire $action): bool
    {
        return $this->isInStructureScope($user, $this->resolveStructure($action));
    }

    protected function resolveStructure(ActionPrioritaire $action): ?Structure
    {
        if ($action->structure) {
            return $action->structure->loadMissing('structureParent');
        }

        return optional($action->axeStrategique)->structure?->loadMissing('structureParent');
    }

    protected function resolveStructureFromRequest(): ?Structure
    {
        $structureId = request()->input('structure_id');
        if ($structureId) {
            return Structure::with('structureParent')->find($structureId);
        }

        $axeId = request()->input('axe_strategique_id');
        if ($axeId) {
            return optional(AxeStrategique::with('structure.structureParent')->find($axeId))->structure;
        }

        return null;
    }
}
