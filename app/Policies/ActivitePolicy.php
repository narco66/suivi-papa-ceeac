<?php

namespace App\Policies;

use App\Models\Activite;
use App\Models\Structure;
use App\Models\User;
use App\Policies\Concerns\StructureScope;

class ActivitePolicy
{
    use StructureScope;

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Activite $activite): bool
    {
        return $this->isInStructureScope($user, $this->resolveStructure($activite));
    }

    public function create(User $user): bool
    {
        return $this->isInStructureScope($user, $this->resolveStructureFromRequest());
    }

    public function update(User $user, Activite $activite): bool
    {
        return $this->isInStructureScope($user, $this->resolveStructure($activite));
    }

    public function delete(User $user, Activite $activite): bool
    {
        return $this->isInStructureScope($user, $this->resolveStructure($activite));
    }

    protected function resolveStructure(Activite $activite): ?Structure
    {
        return $this->fetchStructure($activite->direction_id);
    }

    protected function resolveStructureFromRequest(): ?Structure
    {
        return $this->fetchStructure(request()->input('direction_id'));
    }

    protected function fetchStructure($directionId): ?Structure
    {
        if (!$directionId) {
            return null;
        }

        return Structure::with('structureParent')->find($directionId);
    }
}
