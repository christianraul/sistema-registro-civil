<?php

namespace App\Http\Controllers\Registrador;

use App\Http\Controllers\Controller;
use App\Models\Estado;
use App\Models\EstadoCivil;
use App\Models\Sexo;
use App\Models\Lugargeografico;
use App\Models\Nacionalidad;
use App\Models\Persona;
use App\Models\Tipodni;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PersonaController extends Controller
{
    public function index(Request $request)
    {
        $buscar = $request->buscar;
        $personas = Persona::when($buscar, function ($query) use ($buscar) {
            $query->where('p_nombre', 'ILIKE', "%$buscar%")
                ->orWhere('p_apellido', 'ILIKE', "%$buscar%")
                ->orWhere('dni', 'ILIKE', "%$buscar%");
        })
            ->orderBy('id_persona')
            ->paginate(10)
            ->withQueryString();
        $tipoDNI = Tipodni::all();
        $genero = Sexo::all();
        $estadoCivil = EstadoCivil::all();
        $nacionalidad = Nacionalidad::all();
        $estado = Estado::all();
        $lugarnacimiento = Lugargeografico::all();

        return view('registrador.personas.index', compact('personas', 'tipoDNI', 'genero', 'estadoCivil', 'nacionalidad', 'estado', 'lugarnacimiento'));
    }

    public function store(Request $request)
    {


        Persona::create([

            'id_tipo_dni' => $request->id_tip_dni,
            'dni' => $request->dni,
            'primer_nombre' => $request->primer_nombre,
            'segundo_nombre' => $request->segundo_nombre,
            'primer_apellido' => $request->primer_apellido,
            'segundo_apellido' => $request->segundo_apellido,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'id_sexo' => $request->id_sexo,
            'id_estado_civil' => $request->id_estado_civil,
            'id_nacionalidad' => $request->id_nacionalidad,
            'id_estado' => $request->id_estado,
            'id_lugar_geografico' => $request->id_lugar_geografico,

        ]);
        /* dd($request->all()); */

        return redirect()
            ->route('registrador.personas.index')
            ->with('success', 'Persona registrada correctamente');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'dni' => [
                'required',
                'digits:8',
                Rule::unique('persona', 'dni')->ignore($id, 'id_persona')
            ]
        ], [
            'dni.required' => 'El DNI es obligatorio.',
            'dni.digits' => 'El DNI debe tener 8 números.',
            'dni.unique' => 'El DNI ya está registrado en el sistema.'
        ]);


        $persona = Persona::findOrFail($id);

        $persona->update([
            'id_tipo_dni' => $request->id_tip_dni,
            'dni' => $request->dni,
            'primer_nombre' => $request->primer_nombre,
            'segundo_nombre' => $request->segundo_nombre,
            'primer_apellido' => $request->primer_apellido,
            'segundo_apellido' => $request->segundo_apellido,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'id_sexo' => $request->id_sexo,
            'id_estado_civil' => $request->id_estado_civil,
            'id_nacionalidad' => $request->id_nacionalidad,
            'id_estado' => $request->id_estado,
            'id_lugar_geografico' => $request->id_lugar_geografico,
        ]);

        return redirect()
            ->route('registrador.personas.index')
            ->with('success', 'Persona actualizada correctamente');
    }
    public function destroy($id)
    {
        Persona::where('id_persona', $id)->delete();

        return redirect()
            ->route('registrador.personas.index')
            ->with('success', 'Persona eliminada correctamente');
    }
    /* Buscar persona por dni en modal de nacimiento */
    public function buscarPersona(Request $request)
    {
        $persona = Persona::where('dni', $request->dni)->first();

        if ($persona) {
            return response()->json([
                'existe' => true,
                'persona' => $persona
            ]);
        }

        return response()->json([
            'existe' => false
        ]);
    }
}
