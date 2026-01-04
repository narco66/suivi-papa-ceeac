<?php

namespace App\Providers;

use App\Models\ActionPrioritaire;
use App\Models\Activite;
use App\Models\Tache;
use App\Policies\ActionPrioritairePolicy;
use App\Policies\ActivitePolicy;
use App\Policies\TachePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        ActionPrioritaire::class => ActionPrioritairePolicy::class,
        Activite::class => ActivitePolicy::class,
        Tache::class => TachePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        Gate::before(fn ($user, $ability) => $user->hasRole('super-admin') ? true : null);
    }
}
