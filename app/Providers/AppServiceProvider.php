<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Lance une erreur dès qu'une liste provoque une requête de plus par ligne (problème N+1).
        // Actif partout sauf en production.
        Model::preventLazyLoading(! $this->app->isProduction());
    }
}
