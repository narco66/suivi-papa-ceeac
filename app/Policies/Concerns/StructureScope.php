<?php

namespace App\Policies\Concerns;

use App\Models\Structure;
use App\Models\User;

trait StructureScope
{
    protected function hasHighLevelRole(User $user): bool
    {
        return $user->hasAnyRole([
            'Président de la Commission',
            'Vice-Président de la Commission',
            'Secrétaire Général',
            'Cabinet du Président',
            'Audit Interne',
            'Contrôle Financier Central',
            'Agence Comptable Centrale',
            'Administrateur système',
            'super-admin',
        ]);
    }

    protected function isInStructureScope(User $user, ?Structure $structure): bool
    {
        if ($this->hasHighLevelRole($user)) {
            return true;
        }

        if (!$structure || !$user->structure_id) {
            return false;
        }

        $userStructure = $user->structure ?? Structure::with('structureParent')->find($user->structure_id);
        if (!$userStructure) {
            return false;
        }

        return $this->areStructuresLinked($userStructure, $structure);
    }

    protected function areStructuresLinked(Structure $a, Structure $b): bool
    {
        if ($a->id === $b->id) {
            return true;
        }

        return $this->isAncestor($a, $b) || $this->isAncestor($b, $a);
    }

    protected function isAncestor(Structure $ancestor, Structure $descendant): bool
    {
        $current = $descendant;
        while ($current) {
            if ($current->id === $ancestor->id) {
                return true;
            }
            $current = $current->structureParent;
        }

        return false;
    }
}
