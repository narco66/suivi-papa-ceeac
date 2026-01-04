<?php

namespace Database\Factories;

use App\Models\Papa;
use Illuminate\Database\Eloquent\Factories\Factory;
use Database\Seeders\SeedConfig;

class PapaFactory extends Factory
{
    protected $model = Papa::class;

    public function definition()
    {
        $status = ['en_preparation', 'soumis_validation', 'valide', 'verrouille', 'archive'];

        return [
            'annee' => $this->faker->randomElement(SeedConfig::YEARS),
            'version' => $this->faker->randomElement(SeedConfig::VERSIONS),
            'intitule' => 'PAPA ' . $this->faker->year . ' - ' . $this->faker->words(4, true),
            'description' => $this->faker->paragraph,
            'statut' => $this->faker->randomElement($status),
            'metadata' => [],
        ];
    }
}
