<?php

namespace Database\Factories;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AuditLogFactory extends Factory
{
    protected $model = AuditLog::class;

    public function definition()
    {
        $actions = ['create','update','delete','validate','reject','export','login'];

        return [
            'user_id' => User::factory(),
            'action' => $this->faker->randomElement($actions),
            'model_type' => $this->faker->randomElement([
                'App\Models\ActionPrioritaire',
                'App\Models\Activite',
                'App\Models\ObjetifGlobal',
                'App\Models\Papa',
                'App\Models\Document',
            ]),
            'model_id' => $this->faker->numberBetween(1, 100),
            'ip_address' => $this->faker->ipv4,
            'user_agent' => $this->faker->userAgent,
            'old_values' => null,
            'new_values' => null,
            'description' => $this->faker->sentence,
            'metadata' => [],
        ];
    }
}
