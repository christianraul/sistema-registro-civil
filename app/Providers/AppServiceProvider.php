<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Carbon;
/* Diseño en Bootstrap */
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use App\Models\Lugargeografico;
use App\Models\TipoDNI;
use App\Models\Sexo;
use App\Models\EstadoCivil;
use App\Models\Nacionalidad;
use App\Models\Estado;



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
        Carbon::setLocale('es'); // fuerza español
        setlocale(LC_TIME, 'es_PE.UTF-8', 'es_PE', 'spanish'); // para strftime y traducciones del sistema
        Paginator::useBootstrap();
        /* Para ver la variables del modal de registro usuario */
        View::composer('registrador.personas.modal-insert', function ($view) {

        $view->with('tipoDNI', TipoDNI::all());
        $view->with('lugarnacimiento', Lugargeografico::all());
        $view->with('genero', Sexo::all());
        $view->with('estadoCivil', EstadoCivil::all());
        $view->with('nacionalidad', Nacionalidad::all());
        $view->with('estado', Estado::all());
    });
    }

}
