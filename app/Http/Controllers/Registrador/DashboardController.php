<?php

namespace App\Http\Controllers\Registrador;

use App\Http\Controllers\Controller;

use App\Models\Persona;

class DashboardController extends Controller
{
    public function index()
    {
        $personas = Persona::count();

        $mujeres = Persona::whereHas('sexo', function ($query) {
        $query->where('nombre', 'Mujer');
        })->count();

        $varones = Persona::whereHas('sexo', function ($query) {
        $query->where('nombre', 'Varón');
        })->count();

        return view('registrador.dashboard', compact(
            'personas',
            'mujeres',
            'varones'
        ));
        return view ('registrador.dashboard');
    }
}
