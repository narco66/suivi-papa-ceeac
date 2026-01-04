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
        Schema::create('kpis', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('intitule');
            $table->text('description');
            
            // Rattachement polymorphique à un niveau de la chaîne PAPA
            $table->nullableMorphs('rattachable'); // objectif_global_id, axe_strategique_id, action_prioritaire_id, activite_id
            
            $table->enum('type', ['quantitatif', 'qualitatif', 'binaire', 'financier', 'temporel']);
            $table->string('methode_calcul')->nullable();
            $table->string('source_donnees')->nullable();
            $table->enum('periodicite_mesure', ['mensuelle', 'trimestrielle', 'semestrielle', 'annuelle'])->default('annuelle');
            $table->decimal('valeur_cible', 15, 2)->nullable();
            $table->decimal('valeur_actuelle', 15, 2)->default(0);
            $table->decimal('valeur_baseline', 15, 2)->nullable();
            $table->decimal('seuil_alerte_bas', 15, 2)->nullable();
            $table->decimal('seuil_alerte_haut', 15, 2)->nullable();
            $table->foreignId('responsable_suivi_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('statut', ['brouillon', 'actif', 'archive'])->default('brouillon');
            $table->boolean('calcul_automatique')->default(false);
            $table->json('valeurs_historiques')->nullable(); // Historisation des valeurs mesurées
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Note: nullableMorphs() crée déjà l'index sur rattachable_type et rattachable_id
            $table->index('type');
            $table->index('statut');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kpis');
    }
};
