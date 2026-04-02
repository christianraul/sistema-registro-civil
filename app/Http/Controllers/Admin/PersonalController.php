<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Personaloficina;
use Illuminate\Http\Request;
use App\Models\Persona;
use App\Models\Cargo;
use App\Models\Usuario;
use App\Models\Rol;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;


class PersonalController extends Controller
{
    public function index()
    {

        $buscar = request()->buscar;

        $personales = Personaloficina::with(['cargo', 'usuario']) // 🔥 relaciones
        ->when($buscar, function ($query) use ($buscar) {
            $query->whereHas('usuario', function ($q) use ($buscar) {
                $q->where('email', 'ILIKE', "%$buscar%");
            });
        })
            ->orderBy('id_personal')
            ->paginate(5)
            ->withQueryString();

        $personas = Persona::all();
        $cargos = Cargo::all();
        $usuario = Usuario::all();
        $roles = Rol::all();

        return view('admin.usuarios.index', compact(
            'personales',
            'personas',
            'cargos',
            'roles',
            'usuario'
        ));
    }

    public function store(Request $request)
    {

       DB::beginTransaction();

        try {

            // 1️⃣ Crear usuario
            $usuario = Usuario::create([
                'email' => $request->email,
                'password'=>Hash::make($request->password),
                'id_rol' => $request->id_rol
            ]);

            // 2️⃣ Crear personal oficina
            Personaloficina::create([
                'id_persona' => $request->id_persona,
                'id_cargo' => $request->id_cargo,
                'id_usuario' => $usuario->id_usuario
            ]);

            DB::commit();

            return redirect()
                ->route('admin.usuarios.index')
                ->with('success', 'Usuario registrado correctamente');
        } catch (\Exception $e) {

            DB::rollBack();
            return back()->with('error', 'Error al registrar');
        }
    }

    public function show($id)
    {

    }
}
