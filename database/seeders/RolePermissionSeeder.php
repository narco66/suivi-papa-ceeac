<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    protected array $permissions = [
        'papa.*',
        'objectifs.*',
        'axes.*',
        'actions_prioritaires.*',
        'activites.*',
        'taches.*',
        'kpi.*',
        'alertes.*',
        'risques.*',
        'documents.*',
        'preuves.*',
        'validations.*',
        'reporting.*',
        'import_export.*',
        'audit_logs.*',
        'structures.*',
        'users.*',
        'roles_permissions.*',
        'export.pdf',
        'export.xlsx',
        'lock.papa_version',
        'submit.validation',
        'approve.validation',
        'reject.validation',
        'publish.opendata',
    ];

    protected array $specificPermissions = [
        'papas.view','papas.create','papas.edit','papas.delete','papas.validate','papas.lock','papas.consolidate',
        'objectifs-globaux.view','objectifs-globaux.create','objectifs-globaux.edit','objectifs-globaux.delete',
        'axes-strategiques.view','axes-strategiques.create','axes-strategiques.edit','axes-strategiques.delete',
        'actions-prioritaires.view','actions-prioritaires.create','actions-prioritaires.edit','actions-prioritaires.delete',
        'activites.view','activites.create','activites.edit','activites.delete','activites.chiffrer',
        'taches.view','taches.create','taches.edit','taches.delete','taches.update-avancement',
        'kpis.view','kpis.create','kpis.edit','kpis.delete','kpis.update-valeur',
        'alertes.view','alertes.create','alertes.edit','alertes.delete','alertes.traiter','alertes.cloturer','alertes.escalader','alertes.notifier',
        'documents.view','documents.create','documents.edit','documents.delete','documents.upload','documents.archive','documents.unarchive',
        'preuves.view','preuves.create','preuves.edit','preuves.delete','preuves.validate','preuves.reject','preuves.mark-incomplete',
        'validations.view','validations.create','validations.perform','validations.perform-all',
        'reporting.access',
        'import_export.upload',
    ];

    protected array $roleMatrix = [
        'super-admin' => ['*'],
        'administrateur' => [
            'users.*', 'roles_permissions.*', 'structures.*', 'reporting.*', 'audit_logs.*', 'documents.*', 'publish.opendata',
        ],
        'admin-dsi' => ['import_export.*', 'export.pdf', 'export.xlsx', 'audit_logs.*'],
        'president' => ['papa.*', 'lock.papa_version', 'approve.validation', 'reporting.*'],
        'vice-president' => ['papa.*', 'reporting.*', 'alertes.*'],
        'commissaire' => ['objectifs.*', 'axes.*', 'actions_prioritaires.*', 'validations.*'],
        'secretaire-general' => ['activites.*', 'taches.*', 'validations.*', 'documents.*'],
        'cabinet-president' => ['alertes.*', 'documents.*', 'validations.*'],
        'directeur' => ['actions_prioritaires.*', 'activites.*', 'taches.*', 'kpi.*', 'alertes.*'],
        'chef-service' => ['activites.*', 'taches.*', 'kpi.*'],
        'controle-audit' => ['preuves.*', 'alertes.*', 'validations.*', 'audit_logs.*'],
        'agent' => ['taches.*', 'activites.*', 'preuves.*'],
    ];

    public function run(): void
    {
        Permission::query()->delete();
        Role::query()->delete();

        foreach (array_merge($this->permissions, $this->specificPermissions) as $permission) {
            Permission::create(['name' => $permission]);
        }

        foreach ($this->roleMatrix as $role => $perms) {
            $roleModel = Role::create(['name' => $role]);

            if (in_array('*', $perms, true)) {
                $roleModel->syncPermissions(Permission::all());
                continue;
            }

            $roleModel->syncPermissions($perms);
        }
    }
}
