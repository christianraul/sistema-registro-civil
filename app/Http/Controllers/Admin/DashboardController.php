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
        $nacimientos = ActaNacimiento::count();
        $matrimonios = ActaMatrimonio::count();
        $defunciones = ActaDefuncion::count();
        $usuarios = Usuario::count();

        return view('admin.dashboard', compact(
            'nacimientos',
            'matrimonios',
            'defunciones',
            'usuarios'
        ));
        return view('admin.dashboard'); // tu vista admin/dashboard.blade.php
    }
}
