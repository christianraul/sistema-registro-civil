<div class="modal fade modal-xl" id="modalPersona">

    <div class="modal-dialog">

        <div class="modal-content">

            <form method="POST" action="{{ route('registrador.personas.store') }}">

                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Registro de la Persona</h5>
                </div>

                <div class="modal-body">

                    <div class="row">
                        <div class="col-sm-12">
                            <div class="row">
                                <div class="col-2 col-sm-3">

                                    <label class="mb-2 mt-2"><b>Lugar de Nacimiento</b></label>
                                    <div class="d-flex gap-2">
                                        <select name="id_lugar_nacimiento_fk" class="form-control" required>
                                            <option value="">-- Seleccionar --</option>
                                            @foreach ($lugarnacimiento as $lnaci)
                                                <option value="{{ $lnaci->id_lugar_nacimiento }}">
                                                    {{ $lnaci->lugar_region }} - {{ $lnaci->lugar_provincia }} -
                                                    {{ $lnaci->lugar_distrito }} - {{ $lnaci->lugar_centro_poblado }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                            data-bs-target="#modalLugar2">
                                            <i class="bi bi-plus-circle"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="col-4 col-sm-3">
                                    <label class="mb-2 mt-2"><b>Primer nombre</b></label>

                                    <input type="text" name="p_nombre" id="p_nombre" class="form-control mb-2"
                                        placeholder="Ingrese primer nombre"required>
                                </div>
                                <div class="col-4 col-sm-3">
                                    <label class="mb-2 mt-2"><b>Segundo nombre</b></label>

                                    <input type="text" name="s_nombre" id="s_nombre" class="form-control mb-2"
                                        placeholder="Ingrese segundo nombre"required>
                                </div>
                                <div class="col-4 col-sm-3">
                                    <label class="mb-2 mt-2"><b>Primer Apellido</b></label>

                                    <input type="text" name="p_apellido" id="p_apellido" class="form-control mb-2"
                                        placeholder="Ingrese primer apellido" required>
                                </div>
                                <div class="col-4 col-sm-3">
                                    <label class="mb-2 "><b>Segundo Apellido</b></label>

                                    <input type="text" name="s_apellido" id="s_apellido" class="form-control mb-2"
                                        placeholder="Ingrese segundo apellido" required>
                                </div>
                                <div class="col-8 col-sm-3">
                                    <label class="mb-2"><b>Tipo de DNI</b></label>

                                    <select name="id_tipodni_fk" id="tipoDocumento" class="form-control" required>
                                        <option value="" disabled selected>-- Seleccionar --</option>
                                        @foreach ($tipoDNI as $tipo)
                                            <option value="{{ $tipo->id_tipodni }}">
                                                {{ $tipo->tipo_dni }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-4 col-sm-3">
                                    <label class="mb-2"><b id="labelDocumento">Número de documento</b></label>
                                    <input type="text" name="dni" id="dni" class="form-control mb-2"
                                        placeholder="Ingrese número" required>
                                </div>
                                <div class="col-4 col-sm-3">
                                    <label class="mb-2"><b>Fecha de Nacimiento</b></label>
                                    <input type="date" name="fecha_nacimiento" id="fecha_nacimiento"
                                        class="form-control mb-2" required>
                                </div>
                                <div class="col-4 col-sm-3">
                                    <label class="mb-2"><b>Genero</b></label>
                                    <select name="id_genero_fk" class="form-control" required>
                                        <option value="">-- Seleccionar --</option>
                                        @foreach ($genero as $generop)
                                            <option value="{{ $generop->id_genero }}">
                                                {{ $generop->tipo_genero }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-4 col-sm-3">
                                    <label class="mb-2"><b>Estado Civil</b></label>
                                    <select name="id_estado_civil_fk" class="form-control" required>
                                        <option value="">-- Seleccionar --</option>
                                        @foreach ($estadoCivil as $estadoc)
                                            <option value="{{ $estadoc->id_estado_civil }}">
                                                {{ $estadoc->tipo_estado_civil }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-4 col-sm-3">
                                    <label class="mb-2"><b>Nacionalidad</b></label>
                                    <select name="id_nacionalidad" class="form-control" required>
                                        <option value="">-- Seleccionar --</option>
                                        @foreach ($nacionalidad as $nacio)
                                            <option value="{{ $nacio->id_nacionalidad }}">
                                                {{ $nacio->nombre_nacionalidad }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-4 col-sm-3">
                                    <label class="mb-2"><b>Estado</b></label>
                                    <select name="id_estado_fk" class="form-control" required>
                                        <option value="">-- Seleccionar --</option>
                                        @foreach ($estado as $estadov)
                                            <option value="{{ $estadov->id_estado }}">
                                                {{ $estadov->estado }}
                                            </option>
                                        @endforeach
                                    </select>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button class="btn btn-success">
                        Guardar
                    </button>

                </div>

            </form>

        </div>
    </div>


</div>
<div class="modal fade" id="modalLugar2">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">
                <h5>Nuevo Lugar de Nacimiento</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{-- {{ route('lugares.store') }} --}}" method="POST">

                @csrf

                <div class="modal-body">

                    <label class="mb-2"><b>Región</b></label>
                    <input type="text" name="lugar" class="form-control">
                    <label class="mb-2"><b>Provincia</b></label>
                    <input type="text" name="lugar" class="form-control">
                    <label class="mb-2"><b>Distrito</b></label>
                    <input type="text" name="lugar" class="form-control">
                    <label class="mb-2"><b>Centro Poblado</b></label>
                    <input type="text" name="lugar" class="form-control">
                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                        onclick="abrirModalPersona()">
                        Cancelar
                    </button>

                    <button class="btn btn-primary">
                        Guardar
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
<script>
    function abrirModalPersona() {

        let modalPersona = new bootstrap.Modal(
            document.getElementById('modalPersona')
        );

        modalPersona.show();

    }

    document.getElementById("tipoDocumento").addEventListener("change", function() {

        let texto = this.options[this.selectedIndex].text;
        let label = document.getElementById("labelDocumento");
        let input = document.getElementById("dni");

        if (texto === "DNI") {
            label.innerText = "Número de DNI";
            input.placeholder = "Ingrese 8 dígitos";
        } else if (texto === "CUI") {
            label.innerText = "CUI";
            input.placeholder = "Ingrese número de CUI";
        } else if (texto === "Carnet de Extranjería") {
            label.innerText = "Carnet de extranjería";
            input.placeholder = "Ingrese número de carnet";
        } else if (texto === "Pasaporte") {
            label.innerText = "Número de pasaporte";
            input.placeholder = "Ingrese número de pasaporte";
        } else {
            label.innerText = "Número de documento";
            input.placeholder = "Ingrese número";
        }

    });
</script>
