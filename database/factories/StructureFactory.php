<?php

namespace Database\Factories;

use App\Models\Structure;
use Illuminate\Database\Eloquent\Factories\Factory;

class StructureFactory extends Factory
{
    protected $model = Structure::class;

    public function definition()
    {
        $types = ['departement', 'direction', 'structure_rattachee', 'cabinet_president', 'secretariat_general'];
        $niveaux = ['strategique', 'sectoriel', 'administratif', 'operationnel', 'controle_audit'];

        return [
            'code' => strtoupper($this->faker->unique()->bothify('ST-??###')),
            'nom' => $this->faker->unique()->company . ' Structure',
            'description' => $this->faker->sentence(10),
            'type' => $this->faker->randomElement($types),
            'niveau_institutionnel' => $this->faker->randomElement($niveaux),
            'actif' => true,
            'ordre' => $this->faker->numberBetween(1, 100),
            'metadata' => [
                'site' => $this->faker->city,
                'telephone' => $this->faker->phoneNumber,
            ],
        ];
    }
}
