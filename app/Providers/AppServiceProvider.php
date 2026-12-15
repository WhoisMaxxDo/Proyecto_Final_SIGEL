<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        Gate::define('prestamos.registrar', function (User $usuario): bool {
            return $usuario->estaActivo()
                && ($usuario->esAdministrador() || $usuario->esOperador());
        });

        Gate::define('equipos.consultar', function (User $usuario): bool {
            return $usuario->estaActivo()
                && ($usuario->esAdministrador() || $usuario->esOperador());
        });

        Gate::define('administrar', function (User $usuario): bool {
            return $usuario->estaActivo() && $usuario->esAdministrador();
        });
    }
}
