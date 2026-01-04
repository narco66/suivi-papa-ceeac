<?php

namespace Database\Factories;

use App\Models\Document;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class DocumentFactory extends Factory
{
    protected $model = Document::class;

    public function definition()
    {
        $filename = Str::slug($this->faker->words(3, true)) . '.pdf';

        return [
            'titre' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph,
            'fichier_nom' => $filename,
            'fichier_chemin' => 'documents/' . $filename,
            'fichier_type_mime' => 'application/pdf',
            'fichier_taille' => $this->faker->numberBetween(1024, 2048000),
            'extension' => 'pdf',
            'type' => $this->faker->randomElement(['rapport','decision','note','pv','document_financier','preuve','rapport_genere']),
            'categorie' => 'preuve',
            'version' => '1.0',
            'statut' => $this->faker->randomElement(['brouillon','final','valide','archive']),
            'niveau_confidentialite' => $this->faker->randomElement(['public_interne','restreint','sensible','confidentiel']),
            'auteur_id' => null,
            'metadata' => [],
        ];
    }
}
