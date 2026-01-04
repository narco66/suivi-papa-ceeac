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
        Schema::table('users', function (Blueprint $table) {
            // Données professionnelles institutionnelles
            $table->string('fonction')->nullable(); // Commissaire, Directeur, Chef de service, etc.
            $table->foreignId('structure_id')->nullable()->after('email')->constrained('structures')->nullOnDelete();
            $table->enum('niveau_institutionnel', ['strategique', 'sectoriel', 'administratif', 'operationnel', 'controle_audit'])->nullable();
            $table->foreignId('superieur_hierarchique_id')->nullable()->constrained('users')->nullOnDelete();
            
            // Données de contact
            $table->string('telephone')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('telephone_secondaire')->nullable();
            $table->string('email_secondaire')->nullable();
            $table->string('adresse_batiment')->nullable();
            $table->string('adresse_ville')->nullable();
            $table->string('adresse_pays')->nullable();
            $table->string('localisation')->nullable(); // Pays/Ville optionnelle
            
            // Données visuelles
            $table->string('avatar')->nullable(); // Chemin vers la photo/avatar
            
            // Données complémentaires
            $table->text('signature_electronique')->nullable();
            $table->string('langue_preferee', 5)->default('fr');
            $table->string('fuseau_horaire', 50)->default('Africa/Brazzaville');
            $table->json('preferences_notification')->nullable(); // application, email, whatsapp
            $table->text('notes_internes')->nullable(); // Admin uniquement
            
            // Statut du compte
            $table->enum('statut_compte', ['actif', 'suspendu', 'desactive'])->default('actif');
            
            $table->index('structure_id');
            $table->index('statut_compte');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['structure_id']);
            $table->dropForeign(['superieur_hierarchique_id']);
            $table->dropColumn([
                'fonction',
                'structure_id',
                'niveau_institutionnel',
                'superieur_hierarchique_id',
                'telephone',
                'whatsapp',
                'telephone_secondaire',
                'email_secondaire',
                'adresse_batiment',
                'adresse_ville',
                'adresse_pays',
                'localisation',
                'avatar',
                'signature_electronique',
                'langue_preferee',
                'fuseau_horaire',
                'preferences_notification',
                'notes_internes',
                'statut_compte',
            ]);
        });
    }
};
