<?php

namespace App\Providers;

use App\Models\Petition;
use App\Policies\PetitionPolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Paginación con estilo de Bootstrap
        Paginator::useBootstrapFive();

        // Registrar la Policy del modelo Petition
        Gate::policy(Petition::class, PetitionPolicy::class);
    }
}
