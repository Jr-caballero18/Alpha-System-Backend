<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Usuario;
use App\Models\Libro;
use App\Models\Prestamo;
use App\Observers\AuditoriaObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('es-bibliotecario', fn (?Usuario $u) => $u !== null && (int) $u->idTipoUsr === 1);
        Libro::observe(AuditoriaObserver::class);
        Usuario::observe(AuditoriaObserver::class);
        Prestamo::observe(AuditoriaObserver::class);
    }
}
