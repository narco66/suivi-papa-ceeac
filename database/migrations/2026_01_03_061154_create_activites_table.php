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
        Schema::create('activites', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('action_prioritaire_id')->constrained('actions_prioritaires')->cascadeOnDelete();
            $table->foreignId('direction_id')->constrained('structures')->cascadeOnDelete(); // Direction responsable obligatoire
            $table->string('intitule');
            $table->text('description');
            $table->foreignId('responsable_operationnel_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('date_debut_prevu')->nullable();
            $table->date('date_fin_prevu')->nullable();
            $table->date('date_debut_reel')->nullable();
            $table->date('date_fin_reel')->nullable();
            $table->integer('duree_estimee_jours')->nullable();
            $table->enum('priorite', ['elevee', 'moyenne', 'faible'])->nullable();
            $table->enum('statut', ['non_demarree', 'en_cours', 'en_retard', 'achevee', 'suspendue', 'annulee'])->default('non_demarree');
            
            // Chiffrage financier (obligatoire si possible)
            $table->decimal('cout_estime_total', 15, 2)->nullable();
            $table->string('devise', 3)->default('XOF'); // FCFA par défaut
            $table->enum('source_financement', ['budget_communautaire', 'partenaire', 'financement_mixte', 'autre'])->nullable();
            $table->string('source_financement_detail')->nullable();
            $table->year('exercice_budgetaire')->nullable();
            
            // Ventilation budgétaire (optionnelle mais recommandée)
            $table->decimal('budget_personnel', 15, 2)->default(0);
            $table->decimal('budget_fonctionnement', 15, 2)->default(0);
            $table->decimal('budget_investissement', 15, 2)->default(0);
            $table->decimal('budget_prestations', 15, 2)->default(0);
            $table->decimal('budget_autres', 15, 2)->default(0);
            
            // Suivi financier en exécution
            $table->decimal('montant_engage', 15, 2)->default(0);
            $table->decimal('montant_realise', 15, 2)->default(0);
            $table->decimal('taux_execution_financiere', 5, 2)->default(0);
            
            // Avancement physique (calculé automatiquement)
            $table->decimal('avancement_physique', 5, 2)->default(0);
            
            $table->boolean('preuve_requise')->default(true);
            $table->boolean('preuve_validee')->default(false);
            $table->text('justification_non_chiffrage')->nullable(); // Si chiffrage impossible
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('action_prioritaire_id');
            $table->index('direction_id');
            $table->index('statut');
            $table->index('exercice_budgetaire');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activites');
    }
};
