<?php

namespace Database\Factories;

use App\Models\Structure;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition()
    {
        $roles = [
            'Président de la Commission',
            'Vice-Président de la Commission',
            'Commissaire',
            'Secrétaire Général',
            'Cabinet du Président',
            'Directeur',
            'Chef de service',
            'Contrôle'
        ];

        $structure = Structure::inRandomOrder()->first();

        return [
            'name' => $this->faker->name,
            'email' => $this->faker->unique()->companyEmail,
            'password' => '$2y$10$'.Str::random(53),
            'fonction' => $this->faker->randomElement($roles),
            'structure_id' => $structure->id ?? null,
            'niveau_institutionnel' => $this->faker->randomElement(['strategique','sectoriel','administratif','operationnel','controle_audit']),
            'superieur_hierarchique_id' => null,
            'telephone' => $this->faker->phoneNumber,
            'whatsapp' => $this->faker->phoneNumber,
            'telephone_secondaire' => $this->faker->optional()->phoneNumber,
            'email_secondaire' => $this->faker->optional()->companyEmail,
            'adresse_batiment' => $this->faker->streetAddress,
            'adresse_ville' => $this->faker->city,
            'adresse_pays' => $this->faker->country,
            'localisation' => $this->faker->city,
            'avatar' => null,
            'signature_electronique' => null,
            'langue_preferee' => 'fr',
            'fuseau_horaire' => 'Africa/Douala',
            'preferences_notification' => ['email' => true, 'sms' => false],
            'notes_internes' => $this->faker->sentence,
            'statut_compte' => $this->faker->randomElement(['actif', 'suspendu', 'desactive']),
            'remember_token' => Str::random(10),
        ];
    }
}
