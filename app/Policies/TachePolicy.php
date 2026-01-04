<?php

namespace App\Policies;

use App\Models\Activite;
use App\Models\Structure;
use App\Models\Tache;
use App\Models\User;
use App\Policies\Concerns\StructureScope;

class TachePolicy
{
    use StructureScope;

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Tache $tache): bool
    {
        return $this->isInStructureScope($user, $this->resolveStructure($tache));
    }

    public function create(User $user): bool
    {
        return $this->isInStructureScope($user, $this->resolveStructureFromRequest());
    }

    public function update(User $user, Tache $tache): bool
    {
        return $this->isInStructureScope($user, $this->resolveStructure($tache));
    }

    public function delete(User $user, Tache $tache): bool
    {
        return $this->isInStructureScope($user, $this->resolveStructure($tache));
    }

    protected function resolveStructure(Tache $tache): ?Structure
    {
        return $this->fetchStructure($tache->direction_id ?? optional($tache->activite)->direction_id);
    }

    protected function resolveStructureFromRequest(): ?Structure
    {
        $directionId = request()->input('direction_id');
        if ($directionId) {
            return $this->fetchStructure($directionId);
        }

        $activiteId = request()->input('activite_id');
        if ($activiteId) {
            return optional(Activite::with('direction.structureParent')->find($activiteId))->direction;
        }

        return null;
    }

    protected function fetchStructure($directionId): ?Structure
    {
        if (!$directionId) {
            return null;
        }

        return Structure::with('structureParent')->find($directionId);
    }
}
