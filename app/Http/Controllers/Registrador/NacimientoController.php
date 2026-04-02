<?php

namespace App\Http\Controllers\Registrador;

use Illuminate\Http\Request;
use App\Models\Nacimiento;
use App\Models\Persona;
use App\Models\Lugarocurrencia;
use App\Models\Centro;

class NacimientoController
{
    public function index(Request $request)
    {
        $buscar = $request->buscar;

        $nacimientos = Nacimiento::with('personaNino')
            ->when($buscar, function ($query) use ($buscar) {

                $query->whereHas('personaNino', function ($q) use ($buscar) {
                    $q->where('primer_nombre', 'ILIKE', "%$buscar%")
                        ->orWhere('primer_apellido', 'ILIKE', "%$buscar%")
                        ->orWhere('dni', 'ILIKE', "%$buscar%");
                });
            })
            ->orderBy('id_acta')
            ->paginate(10)
            ->withQueryString();
        $persona = Persona::all();
        $lugarocurrencia = Lugarocurrencia::all();
        $centro = Centro::all();

        return view('registrador.nacimiento.index', compact('nacimientos', 'persona', 'lugarocurrencia', 'centro'));
    }

    public function store(Request $request)
    {
        Nacimiento::created([
            'fecha_nacimiento',
            'id_lugar_ocu_fk',
            'id_nino_fk',
            'id_padre_fk',
            'id_madre_fk',
            'lugar_registro',
            'id_declarante_fk'
        ]);
        return redirect()
            ->route('registrador.nacimiento.index')
            ->with('success', 'Nacimiento registrado correctamente');
    }

}
