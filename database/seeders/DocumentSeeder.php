<?php

namespace Database\Seeders;

use App\Models\ActionPrioritaire;
use App\Models\Document;
use App\Models\Structure;
use App\Models\User;
use Illuminate\Database\Seeder;

class DocumentSeeder extends Seeder
{
    public function run(): void
    {
        $authors = User::role('cabinet-president')->pluck('id')->all();

        $actions = ActionPrioritaire::all();
        foreach ($actions as $action) {
            Document::factory()->count(2)->create([
                'rattachable_type' => ActionPrioritaire::class,
                'rattachable_id' => $action->id,
                'auteur_id' => $this->randomElement($authors),
                'metadata' => ['numero' => 'DOC-' . $action->id],
            ]);
        }

        $structures = Structure::whereIn('type', ['structure_rattachee','cabinet_president'])->get();
        Document::factory()->create([
            'rattachable_type' => get_class($structures->first()),
            'rattachable_id' => $structures->first()->id ?? null,
            'auteur_id' => $this->randomElement($authors),
        ]);
    }

    private function randomElement(array $array): ?int
    {
        if (empty($array)) {
            return null;
        }

        return $array[array_rand($array)];
    }
}
