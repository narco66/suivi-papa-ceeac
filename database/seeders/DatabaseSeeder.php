<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            StructureSeeder::class,
            RolePermissionSeeder::class,
            UserSeeder::class,
            PapaSeeder::class,
            KpiSeeder::class,
            AlerteSeeder::class,
            DocumentSeeder::class,
            ValidationSeeder::class,
            AuditLogSeeder::class,
        ]);
    }
}
