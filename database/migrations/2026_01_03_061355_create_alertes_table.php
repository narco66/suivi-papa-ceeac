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
        Schema::create('alertes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('titre');
            $table->text('description');
            
            // Rattachement polymorphique
            $table->nullableMorphs('rattachable'); // tache_id, activite_id, action_prioritaire_id, axe_strategique_id, objectif_global_id, kpi_id
            
            $table->enum('type', ['retard', 'performance', 'financier', 'conformite', 'risque_strategique'])->default('retard');
            $table->enum('niveau_criticite', ['faible', 'moyen', 'eleve', 'critique'])->default('moyen');
            $table->enum('statut', ['detectee', 'notifiee', 'analyse', 'traitee', 'escaladee', 'cloturee'])->default('detectee');
            $table->boolean('detection_automatique')->default(true);
            $table->foreignId('auteur_id')->nullable()->constrained('users')->nullOnDelete(); // Si créée manuellement
            $table->foreignId('responsable_traitement_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('date_detection');
            $table->timestamp('date_notification')->nullable();
            $table->timestamp('date_traitement')->nullable();
            $table->timestamp('date_cloture')->nullable();
            $table->text('action_corrective')->nullable();
            $table->text('commentaire')->nullable();
            $table->integer('niveau_escalade')->default(0); // 0 = initial, 1+ = escaladé
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Note: nullableMorphs() crée déjà l'index sur rattachable_type et rattachable_id
            $table->index('type');
            $table->index('statut');
            $table->index('niveau_criticite');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alertes');
    }
};
