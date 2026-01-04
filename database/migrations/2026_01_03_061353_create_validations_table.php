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
        Schema::create('validations', function (Blueprint $table) {
            $table->id();
            
            // Rattachement polymorphique (peut valider n'importe quel objet)
            $table->nullableMorphs('validable'); // papa_id, objectif_global_id, axe_strategique_id, action_prioritaire_id, activite_id, tache_id, kpi_id, preuve_id
            
            $table->foreignId('validateur_id')->constrained('users')->cascadeOnDelete();
            $table->enum('niveau_validation', ['operationnel', 'sectoriel', 'administratif', 'strategique', 'collegial'])->default('operationnel');
            $table->enum('decision', ['valide', 'rejete', 'a_completer'])->default('valide');
            $table->text('commentaire')->nullable();
            $table->integer('ordre')->default(0); // Pour workflows séquentiels
            $table->boolean('requis')->default(true);
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Note: nullableMorphs() crée déjà l'index sur validable_type et validable_id
            $table->index('decision');
            $table->index('niveau_validation');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('validations');
    }
};
