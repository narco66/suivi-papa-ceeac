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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('description')->nullable();
            $table->string('fichier_nom');
            $table->string('fichier_chemin'); // Chemin de stockage
            $table->string('fichier_type_mime')->nullable();
            $table->bigInteger('fichier_taille')->nullable(); // Taille en octets
            $table->string('extension')->nullable();
            
            // Rattachement polymorphique (peut être lié à plusieurs objets)
            $table->nullableMorphs('rattachable'); // papa_id, objectif_global_id, axe_strategique_id, action_prioritaire_id, activite_id, tache_id, kpi_id, preuve_id, validation_id, alerte_id
            
            $table->enum('type', ['rapport', 'decision', 'note', 'pv', 'arrete', 'resolution', 'document_financier', 'photo', 'scan', 'attestation', 'preuve', 'modele', 'rapport_genere', 'autre'])->default('autre');
            $table->string('categorie')->nullable();
            $table->string('version')->default('1.0');
            $table->enum('statut', ['brouillon', 'final', 'valide', 'archive'])->default('brouillon');
            $table->enum('niveau_confidentialite', ['public_interne', 'restreint', 'sensible', 'confidentiel'])->default('public_interne');
            $table->foreignId('auteur_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('date_archivage')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Note: nullableMorphs() crée déjà l'index sur rattachable_type et rattachable_id
            $table->index('type');
            $table->index('statut');
            $table->index('niveau_confidentialite');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
