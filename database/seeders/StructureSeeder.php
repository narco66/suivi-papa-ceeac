<?php

namespace Database\Seeders;

use App\Models\Structure;
use Illuminate\Database\Seeder;

class StructureSeeder extends Seeder
{
    public function run(): void
    {
        $structures = [
            ['code' => 'SG', 'nom' => 'Secrétariat Général', 'type' => 'secretariat_general', 'niveau_institutionnel' => 'administratif'],
            ['code' => 'CAB-PR', 'nom' => 'Cabinet du Président', 'type' => 'cabinet_president', 'niveau_institutionnel' => 'strategique'],
            ['code' => 'AUDIT', 'nom' => 'Audit Interne', 'type' => 'structure_rattachee', 'niveau_institutionnel' => 'controle_audit'],
            ['code' => 'ACC', 'nom' => 'Agence Comptable Centrale', 'type' => 'structure_rattachee', 'niveau_institutionnel' => 'controle_audit'],
            ['code' => 'CFC', 'nom' => 'Contrôle Financier Central', 'type' => 'structure_rattachee', 'niveau_institutionnel' => 'controle_audit'],
        ];

        foreach ($structures as $data) {
            Structure::updateOrCreate(['code' => $data['code']], [
                'nom' => $data['nom'],
                'description' => $data['nom'] . ' / Siège CEEAC',
                'type' => $data['type'],
                'niveau_institutionnel' => $data['niveau_institutionnel'],
                'actif' => true,
                'ordre' => 1,
            ]);
        }

        $departements = [
            ['code' => 'DEP-INT', 'nom' => 'Département de l’Intégration', 'niveau_institutionnel' => 'sectoriel'],
            ['code' => 'DEP-DEV', 'nom' => 'Département du Développement', 'niveau_institutionnel' => 'sectoriel'],
            ['code' => 'DEP-ECO', 'nom' => 'Département Economique', 'niveau_institutionnel' => 'sectoriel'],
        ];

        foreach ($departements as $index => $dept) {
            Structure::updateOrCreate(['code' => $dept['code']], [
                'nom' => $dept['nom'],
                'description' => $dept['nom'],
                'type' => 'departement',
                'niveau_institutionnel' => $dept['niveau_institutionnel'],
                'actif' => true,
                'ordre' => 10 + $index,
            ]);
        }

        $directions = [
            ['code' => 'DIR-POL', 'nom' => 'Direction des Politiques', 'parent' => 'DEP-INT'],
            ['code' => 'DIR-INV', 'nom' => 'Direction des Investissements', 'parent' => 'DEP-DEV'],
            ['code' => 'DIR-BUD', 'nom' => 'Direction Budgétaire', 'parent' => 'DEP-ECO'],
        ];

        foreach ($directions as $index => $direction) {
            $parent = Structure::where('code', $direction['parent'])->first();

            Structure::updateOrCreate(['code' => $direction['code']], [
                'nom' => $direction['nom'],
                'description' => $direction['nom'] . ' / ' . ($parent->nom ?? ''),
                'type' => 'direction',
                'niveau_institutionnel' => 'operationnel',
                'structure_parent_id' => $parent?->id,
                'actif' => true,
                'ordre' => 20 + $index,
            ]);
        }
    }
}
