<?php

namespace Database\Seeders;

use App\Models\ActionPrioritaire;
use App\Models\Activite;
use App\Models\AxeStrategique;
use App\Models\ObjectifGlobal;
use App\Models\Papa;
use App\Models\Structure;
use App\Models\Tache;
use App\Models\User;
use Illuminate\Database\Seeder;

class PapaSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('[PapaSeeder] Génération des PAPAs par année/version.');

        $structures = Structure::all();
        $departmentIds = $structures->where('type', 'departement')->pluck('id')->all();
        $directionIds = $structures->where('type', 'direction')->pluck('id')->all();

        $commissaireIds = User::role('commissaire')->pluck('id')->all();
        $directeurIds = User::role('directeur')->pluck('id')->all();
        $chefServiceIds = User::role('chef-service')->pluck('id')->all();
        $presidentId = User::role('president')->first()?->id;

        foreach (SeedConfig::YEARS as $year) {
            foreach (SeedConfig::VERSIONS as $version) {
                $status = $version === '1.0' ? 'valide' : 'en_preparation';

                $papa = Papa::factory()->state([
                    'annee' => $year,
                    'version' => $version,
                    'statut' => $status,
                    'createur_id' => $presidentId,
                ])->create();

                $objectifs = ObjectifGlobal::factory()
                    ->for($papa)
                    ->count(rand(SeedConfig::OBJECTIFS_MIN, SeedConfig::OBJECTIFS_MAX))
                    ->create();

                foreach ($objectifs as $objectif) {
                    $axes = AxeStrategique::factory()
                        ->for($objectif)
                        ->count(rand(SeedConfig::AXES_MIN, SeedConfig::AXES_MAX))
                        ->create([
                            'structure_id' => $this->randomElement($departmentIds),
                            'responsable_id' => $this->randomElement($commissaireIds),
                        ]);

                    foreach ($axes as $axe) {
                        $actions = ActionPrioritaire::factory()
                            ->for($axe)
                            ->count(rand(SeedConfig::ACTIONS_MIN, SeedConfig::ACTIONS_MAX))
                            ->create([
                                'structure_id' => $axe->structure_id,
                                'responsable_id' => $this->randomElement($commissaireIds),
                            ]);

                        foreach ($actions as $action) {
                            $activites = Activite::factory()
                                ->for($action)
                                ->count(rand(SeedConfig::ACTIVITES_MIN, SeedConfig::ACTIVITES_MAX))
                                ->create([
                                    'responsable_operationnel_id' => $this->randomElement($directeurIds),
                                    'direction_id' => $this->randomElement($directionIds),
                                ]);

                            foreach ($activites as $activite) {
                                $tacheCount = rand(SeedConfig::TACHES_MIN, SeedConfig::TACHES_MAX);
                                Tache::factory()
                                    ->count($tacheCount)
                                    ->create([
                                        'activite_id' => $activite->id,
                                        'responsable_id' => $this->randomElement($chefServiceIds),
                                        'direction_id' => $activite->direction_id,
                                    ]);
                            }
                        }
                    }
                }
            }
        }
    }

    private function randomElement(array $array): ?int
    {
        if (empty($array)) {
            return null;
        }

        return $array[array_rand($array)];
    }
}
