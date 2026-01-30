<?php

namespace App\Providers;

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
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // Gate for master role
        Gate::define('manage-users', function ($user) {
            return $user->isMaster();
        });

        // Gate for deleting any image
        Gate::define('delete-any-image', function ($user) {
            return $user->isMaster();
        });

        // Gate for deleting own image
        Gate::define('delete-own-image', function ($user, $image) {
            return $user->id === $image->user_id;
        });
    }
}
