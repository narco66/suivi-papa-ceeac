<?php

namespace Database\Seeders;

use App\Models\Structure;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('[UserSeeder] Création des comptes institutionnels.');

        $structures = Structure::all()->keyBy('code');

        $this->createRoleUser([
            'name' => 'Super Admin CEEAC',
            'email' => 'superadmin@ceeac.int',
            'fonction' => 'Super administrateur',
            'structure_id' => $structures->get('SG')->id ?? null,
        ], 'super-admin');

        $this->createRoleUser([
            'name' => 'Administrateur fonctionnel',
            'email' => 'administrateur@ceeac.int',
            'fonction' => 'Administrateur',
            'structure_id' => $structures->get('SG')->id ?? null,
        ], 'administrateur');

        $this->createRoleUser([
            'name' => 'Administrateur DSI',
            'email' => 'admin-dsi@ceeac.int',
            'fonction' => 'Administrateur DSI',
            'structure_id' => $structures->get('SG')->id ?? null,
        ], 'admin-dsi');

        $this->createRoleUser([
            'name' => 'Président de la Commission',
            'email' => 'president@ceeac.int',
            'fonction' => 'Président',
            'structure_id' => $structures->get('CAB-PR')->id ?? null,
        ], 'president');

        $this->createRoleUser([
            'name' => 'Vice-Président',
            'email' => 'vice-president@ceeac.int',
            'fonction' => 'Vice-Président',
            'structure_id' => $structures->get('CAB-PR')->id ?? null,
        ], 'vice-president');

        $this->createRoleUser([
            'name' => 'Secrétaire Général',
            'email' => 'secretariat.general@ceeac.int',
            'fonction' => 'Secrétaire Général',
            'structure_id' => $structures->get('SG')->id ?? null,
        ], 'secretaire-general');

        $this->createRoleUser([
            'name' => 'Cabinet Chef',
            'email' => 'cabinet.chef@ceeac.int',
            'fonction' => 'Chef Cabinet',
            'structure_id' => $structures->get('CAB-PR')->id ?? null,
        ], 'cabinet-president');

        // Commissaires
        for ($i = 1; $i <= SeedConfig::COMMISSAIRES; $i++) {
            $this->createRoleUser([
                'name' => "Commissaire #{$i}",
                'email' => "commissaire{$i}@ceeac.int",
                'fonction' => 'Commissaire',
                'structure_id' => Structure::where('type', 'departement')->inRandomOrder()->first()->id,
            ], 'commissaire');
        }

        // Directeurs
        for ($i = 1; $i <= SeedConfig::DIRECTORS; $i++) {
            $this->createRoleUser([
                'name' => "Directeur #{$i}",
                'email' => "directeur{$i}@ceeac.int",
                'fonction' => 'Directeur',
                'structure_id' => Structure::where('type', 'direction')->inRandomOrder()->first()->id,
            ], 'directeur');
        }

        // Chefs de service
        for ($i = 1; $i <= 8; $i++) {
            $this->createRoleUser([
                'name' => "Chef de service #{$i}",
                'email' => "chefservice{$i}@ceeac.int",
                'fonction' => 'Chef de service',
                'structure_id' => Structure::where('type', 'direction')->inRandomOrder()->first()->id,
            ], 'chef-service');
        }

        // Agents
        for ($i = 1; $i <= SeedConfig::AGENTS; $i++) {
            $this->createRoleUser([
                'name' => "Agent opérationnel #{$i}",
                'email' => "agent{$i}@ceeac.int",
                'fonction' => 'Agent opérationnel',
                'structure_id' => Structure::where('type', 'direction')->inRandomOrder()->first()->id,
            ], 'agent');
        }

        // Contrôleurs
        for ($i = 1; $i <= 2; $i++) {
            $this->createRoleUser([
                'name' => "Contrôleur audit #{$i}",
                'email' => "controle{$i}@ceeac.int",
                'fonction' => 'Contrôleur audit',
                'structure_id' => Structure::where('code', 'AUDIT')->first()?->id,
            ], 'controle-audit');
        }
    }

    protected function createRoleUser(array $attributes, string $role): User
    {
        $user = User::updateOrCreate(
            ['email' => $attributes['email']],
            array_merge([
                'name' => $attributes['name'],
                'password' => bcrypt('Password123!'),
                'structure_id' => $attributes['structure_id'] ?? null,
                'fonction' => $attributes['fonction'] ?? $role,
                'niveau_institutionnel' => match ($role) {
                    'president', 'vice-president', 'cabinet-president', 'super-admin', 'admin-dsi' => 'strategique',
                    'commissaire' => 'sectoriel',
                    'secretaire-general' => 'administratif',
                    'directeur', 'chef-service', 'agent' => 'operationnel',
                    'controle-audit' => 'controle_audit',
                    default => 'operationnel',
                },
                'telephone' => '233000000',
                'whatsapp' => '233000000',
                'statut_compte' => 'actif',
                'preferences_notification' => ['email' => true],
            ], array_diff_key($attributes, ['name'=>0,'email'=>0,'fonction'=>0,'structure_id'=>0]))
        );

        $user->syncRoles([$role]);

        return $user;
    }
}
