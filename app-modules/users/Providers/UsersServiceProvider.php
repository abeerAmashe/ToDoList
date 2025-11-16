<?php

namespace App\Modules\Users\Providers;

use Illuminate\Support\ServiceProvider;

class UsersServiceProvider extends ServiceProvider
{
    /**
     */
    public function register() {}

    /**
     */
    public function boot()
    {
        $this->loadRoutesFrom(__DIR__ . '/../routes/users-routes.php');

        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
    }
}
