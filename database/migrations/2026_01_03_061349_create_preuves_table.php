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
        Schema::create('preuves', function (Blueprint $table) {
            $table->id();
            $table->string('intitule');
            $table->text('description')->nullable();
            
            // Rattachement polymorphique (peut être lié à plusieurs objets)
            $table->nullableMorphs('rattachable'); // activite_id, tache_id, action_prioritaire_id, axe_strategique_id, objectif_global_id, kpi_id, validation_id
            
            $table->enum('type', ['rapport_technique', 'rapport_institutionnel', 'decision', 'note', 'pv', 'arrete', 'resolution', 'document_financier', 'photo', 'scan', 'attestation', 'lien_officiel', 'donnee_chiffree', 'autre'])->default('autre');
            $table->foreignId('document_id')->nullable(); // Lien vers le document dans la GED (foreign key ajoutée dans migration séparée)
            $table->foreignId('auteur_depot_id')->constrained('users')->cascadeOnDelete();
            $table->enum('statut', ['soumise', 'a_completer', 'validee', 'rejetee'])->default('soumise');
            $table->enum('niveau_confidentialite', ['public_interne', 'restreint', 'sensible', 'confidentiel'])->default('public_interne');
            $table->text('commentaire_validation')->nullable();
            $table->foreignId('validateur_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('date_validation')->nullable();
            $table->string('version')->default('1.0');
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Note: nullableMorphs() crée déjà l'index sur rattachable_type et rattachable_id
            $table->index('statut');
            $table->index('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preuves');
    }
};
