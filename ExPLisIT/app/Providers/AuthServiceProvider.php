<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [];

    public function boot(): void
    {
        $this->registerPolicies();

        Gate::define('viewAdmin', function (User $user) {
            return $user->role === 'admin'; // Adjust this condition based on your user roles
        });

        Gate::define('viewBoarder', function ($user) {
            return $user->role === 'boarder';
        });
    }
}