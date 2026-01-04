<?php

namespace Database\Seeders;

use App\Models\Papa;
use App\Models\User;
use App\Models\Validation;
use Illuminate\Database\Seeder;

class ValidationSeeder extends Seeder
{
    public function run(): void
    {
        $validateurs = User::role(['president','vice-president','commissaire','secretaire-general','cabinet-president'])->pluck('id')->all();

        Papa::all()->each(function (Papa $papa) use ($validateurs) {
            for ($level = 0; $level < SeedConfig::VALIDATIONS_PER_PAPA; $level++) {
                Validation::factory()->create([
                    'validable_type' => Papa::class,
                    'validable_id' => $papa->id,
                    'validateur_id' => $this->randomElement($validateurs),
                    'niveau_validation' => $this->levelName($level),
                    'decision' => $level === 0 ? 'valide' : $this->randomDecision(),
                ]);
            }
        });
    }

    private function levelName(int $index): string
    {
        $levels = ['operationnel','sectoriel','administratif','strategique','collegial'];
        return $levels[$index % count($levels)];
    }

    private function randomDecision(): string
    {
        return collect(['valide','rejete','a_completer'])->random();
    }

    private function randomElement(array $items): ?int
    {
        if (empty($items)) {
            return null;
        }

        return $items[array_rand($items)];
    }
}
