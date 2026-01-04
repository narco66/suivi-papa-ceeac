<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('structures', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('nom');
            $table->text('description')->nullable();
            $table->enum('type', ['departement', 'direction', 'structure_rattachee', 'cabinet_president', 'secretariat_general'])->default('direction');
            $table->enum('niveau_institutionnel', ['strategique', 'sectoriel', 'administratif', 'operationnel', 'controle_audit'])->default('operationnel');
            $table->foreignId('structure_parent_id')->nullable()->constrained('structures')->nullOnDelete();
            $table->boolean('actif')->default(true);
            $table->integer('ordre')->default(0);
            $table->json('metadata')->nullable(); // Pour données additionnelles
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('type');
            $table->index('niveau_institutionnel');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('structures');
    }
};
