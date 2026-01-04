<?php

namespace Database\Factories;

use App\Models\Preuve;
use Illuminate\Database\Eloquent\Factories\Factory;

class PreuveFactory extends Factory
{
    protected $model = Preuve::class;

    public function definition()
    {
        $types = ['rapport_technique','rapport_institutionnel','decision','note','pv','arrete','resolution','document_financier','photo','scan','attestation','lien_officiel','donnee_chiffree','autre'];

        return [
            'intitule' => $this->faker->sentence(5),
            'description' => $this->faker->paragraph,
            'type' => $this->faker->randomElement($types),
            'auteur_depot_id' => null,
            'statut' => $this->faker->randomElement(['soumise','a_completer','validee','rejetee']),
            'niveau_confidentialite' => $this->faker->randomElement(['public_interne','restreint','sensible','confidentiel']),
            'version' => '1.0',
            'metadata' => [],
        ];
    }
}
