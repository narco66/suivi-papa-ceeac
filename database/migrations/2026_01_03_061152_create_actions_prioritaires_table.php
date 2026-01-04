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
        Schema::create('actions_prioritaires', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('axe_strategique_id')->constrained('axes_strategiques')->cascadeOnDelete();
            $table->foreignId('structure_id')->nullable()->constrained('structures')->nullOnDelete(); // Département/SG/Structure rattachée
            $table->string('intitule');
            $table->text('description');
            $table->foreignId('responsable_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('priorite', ['elevee', 'moyenne', 'faible'])->default('moyenne');
            $table->date('date_debut_prevu')->nullable();
            $table->date('date_fin_prevu')->nullable();
            $table->enum('statut', ['brouillon', 'validee', 'en_cours', 'achevee', 'suspendue', 'annulee'])->default('brouillon');
            $table->integer('ordre')->default(0);
            $table->decimal('avancement_physique', 5, 2)->default(0);
            $table->decimal('avancement_financier', 5, 2)->default(0);
            $table->decimal('cout_total_estime', 15, 2)->default(0);
            $table->decimal('budget_execute', 15, 2)->default(0);
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('axe_strategique_id');
            $table->index('structure_id');
            $table->index('statut');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actions_prioritaires');
    }
};
