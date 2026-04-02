<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\Rol;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->buscar;

        $usuarios = Usuario::with('rol')
            ->when($buscar, function ($query) use ($buscar) {

                $query->where('email', 'ILIKE', "%$buscar%");
            })
            ->orderBy('id_usuario')
            ->paginate(5)
            ->withQueryString();

        $roles = Rol::all();

        return view('admin.usuarios.index', compact('usuarios', 'roles'));
    }

    public function store(Request $request)
    {
        Usuario::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'id_rol' => $request->id_rol
        ]);
        /* dd($request->all()); */
        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'Usuario registrado correctamente');
    }

    /* Metodo eliminar registrador o admin */
    public function destroy($id)
    {
        Usuario::where('id_usuario', $id)->delete();

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'Usuario eliminado correctamente');
    }

    /* Metodo editar registrador o admin */
    public function update(Request $request, $id)
    {

        $request->validate([
            'email' => 'required|email|unique:usuario,email,' . $id . ',id_usuario'
        ]);

        $usuario = Usuario::findOrFail($id);

        $usuario->update([
            'email' => $request->email
        ]);

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'Usuario actualizado correctamente');
    }
}
