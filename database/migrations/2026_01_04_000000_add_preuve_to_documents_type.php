<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE `documents`
            MODIFY COLUMN `type` ENUM('rapport','decision','note','pv','arrete','resolution','document_financier','photo','scan','attestation','preuve','modele','rapport_genere','autre') NOT NULL DEFAULT 'autre'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE `documents`
            MODIFY COLUMN `type` ENUM('rapport','decision','note','pv','arrete','resolution','document_financier','photo','scan','attestation','modele','rapport_genere','autre') NOT NULL DEFAULT 'autre'
        ");
    }
};
