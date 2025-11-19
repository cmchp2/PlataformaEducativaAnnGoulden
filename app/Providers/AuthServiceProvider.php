<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Define the Gate for checking if a user is an administrator
        Gate::define('is-admin', function (User $user) {
            return strtolower($user->role) === 'administrador';
        });

        Gate::define('is-docente', function (User $user) {
            return strtolower($user->role) === 'docente';
        });
    }
}
