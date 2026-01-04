<?php

namespace App\Services;

use App\Models\Papa;

/**
 * Service principal de consolidation
 * 
 * Coordonne la consolidation physique et financière
 * Selon Sections 9 et 10 du cahier des charges
 */
class ConsolidationService
{
    public function __construct(
        protected AvancementService $avancementService,
        protected FinanceService $financeService
    ) {
    }

    /**
     * Consolide complètement un PAPA (physique + financier)
     */
    public function consoliderPapaComplet(Papa $papa): array
    {
        // Consolidation physique d'abord (consolide tout depuis le bas)
        $this->avancementService->consoliderPapaComplet($papa);
        $avancementPhysique = $this->avancementService->consoliderPapa($papa);

        // Consolidation financière
        $finances = $this->financeService->consoliderPapa($papa);

        return [
            'avancement_physique' => $avancementPhysique,
            'finances' => $finances,
        ];
    }

    /**
     * Consolide seulement l'avancement physique
     */
    public function consoliderAvancement(Papa $papa): float
    {
        $this->avancementService->consoliderPapaComplet($papa);
        return $this->avancementService->consoliderPapa($papa);
    }

    /**
     * Consolide seulement les finances
     */
    public function consoliderFinances(Papa $papa): array
    {
        $this->financeService->consoliderPapaComplet($papa);
        return $this->financeService->consoliderPapa($papa);
    }
}

