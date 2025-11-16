<?php

namespace App\Modules\Tasks\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use App\Modules\Tasks\Models\Task;

class TasksServiceProvider extends ServiceProvider
{
    public function register()
    {
        // ...
    }

    public function boot()
    {

        Route::model('task', \App\Modules\Tasks\Models\Task::class);

        $this->loadRoutesFrom(__DIR__ . '/../routes/tasks-routes.php');
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

    }
}