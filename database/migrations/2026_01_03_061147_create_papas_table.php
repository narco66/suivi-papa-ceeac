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
        Schema::create('papas', function (Blueprint $table) {
            $table->id();
            $table->year('annee');
            $table->string('version', 20)->default('0.1'); // ex: 0.1, 0.2, 1.0, 1.1
            $table->string('intitule');
            $table->text('description')->nullable();
            $table->enum('statut', ['en_preparation', 'soumis_validation', 'valide', 'verrouille', 'archive'])->default('en_preparation');
            $table->timestamp('date_validation')->nullable();
            $table->timestamp('date_verrouillage')->nullable();
            $table->timestamp('date_cloture')->nullable();
            $table->foreignId('createur_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('validations')->nullable(); // Historique des validations
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Un seul PAPA actif par année
            $table->unique(['annee', 'version']);
            $table->index('statut');
            $table->index('annee');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('papas');
    }
};
