<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ActaNacimiento;
use App\Models\ActaMatrimonio;
use App\Models\ActaDefuncion;
use App\Models\Usuario;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            [
                'icon' => 'bi-person-heart',
                'cantidad' => ActaNacimiento::count(),
                'titulo' => 'Nacimientos',
            ],
            [
                'icon' => 'bi-heart-fill',
                'cantidad' => ActaMatrimonio::count(),
                'titulo' => 'Matrimonios',
            ],
            [
                'icon' => 'bi-archive-fill',
                'cantidad' => ActaDefuncion::count(),
                'titulo' => 'Defunciones',
            ],
           
        ];

        $acciones_rapidas=[
             [
                'url' => route('registrador.personas.index'),
                'icon' => 'bi-person-fill-add',
                'titulo' => 'Registro del Ciudadano',
                'subtitulo' => 'Alta de Nuevo Perfil Civil',

            ],
            [
                'url' => route('registrador.personas.index'),
                'icon' => 'bi-search',
                'titulo' => 'Buscar Persona',
                'subtitulo' => 'Consulta de Base de Datos',
            ],
            [
                'url' => route('registrador.personas.index'),
                'icon' => 'bi-file-earmark-text-fill',
                'titulo' => 'Generar Acta',
                'subtitulo' => 'Emisión de certificados',
            ] 
        ];
        return view('admin.dashboard', compact('stats', 'acciones_rapidas'));
    }
}
