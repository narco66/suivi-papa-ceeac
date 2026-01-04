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
        Schema::create('taches', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('activite_id')->constrained('activites')->cascadeOnDelete();
            $table->foreignId('tache_parent_id')->nullable()->constrained('taches')->nullOnDelete(); // Pour sous-tâches
            $table->string('intitule');
            $table->text('description');
            $table->foreignId('responsable_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('direction_id')->nullable()->constrained('structures')->nullOnDelete(); // Hérité de l'activité mais peut être surchargé
            $table->date('date_debut_prevu')->nullable();
            $table->date('date_fin_prevu')->nullable();
            $table->date('date_debut_reel')->nullable();
            $table->date('date_fin_reel')->nullable();
            $table->integer('duree_estimee_jours')->nullable();
            $table->enum('priorite', ['basse', 'moyenne', 'elevee'])->default('moyenne');
            $table->enum('statut', ['non_demarree', 'en_cours', 'suspendue', 'achevee', 'annulee'])->default('non_demarree');
            $table->decimal('avancement', 5, 2)->default(0); // Pourcentage 0-100
            $table->text('commentaire')->nullable();
            $table->integer('ordre')->default(0);
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('activite_id');
            $table->index('tache_parent_id');
            $table->index('responsable_id');
            $table->index('statut');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('taches');
    }
};
