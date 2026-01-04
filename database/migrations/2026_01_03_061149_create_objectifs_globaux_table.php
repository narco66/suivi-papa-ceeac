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
        Schema::create('objectifs_globaux', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('papa_id')->constrained('papas')->cascadeOnDelete();
            $table->string('intitule');
            $table->text('description');
            $table->date('date_debut')->nullable();
            $table->date('date_fin')->nullable();
            $table->enum('statut', ['brouillon', 'valide', 'verrouille', 'archive'])->default('brouillon');
            $table->integer('ordre')->default(0);
            $table->decimal('avancement_physique', 5, 2)->default(0); // Calculé automatiquement
            $table->decimal('avancement_financier', 5, 2)->default(0); // Calculé automatiquement
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('papa_id');
            $table->index('statut');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('objectifs_globaux');
    }
};
