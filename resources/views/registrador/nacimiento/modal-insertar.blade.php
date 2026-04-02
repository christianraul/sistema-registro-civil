
<div class="modal fade" id="modalNacimiento">

    <div class="modal-dialog">

        <div class="modal-content">

            <form method="POST" action="{{ route('registrador.nacimiento.store') }}">

                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Registro de Nacimientos</h5>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="mb-2"><b>Fecha de Nacimiento</b></label>
                        <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" class="form-control mb-2"
                            required>
                    </div>
                    <div class="mb-3">
                        <label class="mb-2"><b>Lugar de Ocurrencia</b></label>
                        <select name="id_lugar_ocu_fk" class="form-control" required>
                            <option value="">-- Seleccionar --</option>
                            @foreach ($lugarocurrencia as $lugaro)
                                <option value="{{ $lugaro->id_lugar }}">
                                    {{ $lugaro->lugar }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label><b>DNI del Niño</b></label>
                        <div class="input-group mt-2">
                            <input type="text" id="dni_nino" class="form-control" placeholder="Ingrese DNI">

                            <button type="button" class="btn btn-primary"
                                onclick="buscarPersona('dni_nino','resultado_nino','id_nino_fk')">
                                <i class="bi bi-search me-2"></i>Buscar Persona
                            </button>
                            <button type="button" class="btn btn-success"
                                onclick="abrirModalPersona('resultado_nino','id_nino_fk')">
                                +
                            </button>
                        </div>

                        <div class="mt-2" id="resultado_nino"></div>
                    </div>
                    <div class="mb-2">
                        <label><b>DNI de la Madre</b></label>

                        <div class="input-group mt-2">
                            <input type="text" id="dni_madre" class="form-control" placeholder="Ingrese DNI">

                            <button type="button" class="btn btn-primary"
                                onclick="buscarPersona('dni_madre','resultado_madre','id_madre_fk')">
                                Buscar
                            </button>
                            <button type="button" class="btn btn-success" onclick="abrirModalPersona('id_madre_fk')">
                                +
                            </button>
                        </div>

                        <div class="mt-2" id="resultado_madre"></div>
                    </div>
                    <div class="mb-3">
                        <label><b>DNI del Padre</b></label>

                        <div class="input-group mt-2">

                            <input type="text" id="dni_padre" class="form-control" placeholder="Ingrese DNI">

                            <button type="button" class="btn btn-primary"
                                onclick="buscarPersona('dni_padre','resultado_padre','id_padre_fk')">
                                Buscar
                            </button>
                            <button type="button" class="btn btn-success" onclick="abrirModalPersona('id_padre_fk')">
                                +
                            </button>
                        </div>
                        <div class="mt-2" id="resultado_padre"></div>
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

@include('registrador.personas.modal-insert')


<script>
    let contenedorDestino = '';
    let campoDestino = '';

    function abrirModalPersona(contenedor, campo) {

        contenedorDestino = contenedor;
        campoDestino = campo;

        let modal = new bootstrap.Modal(document.getElementById('modalPersona'));
        modal.show();
    }

    function buscarPersona(inputDni, contenedorResultado, campoHidden) {

        let dni = document.getElementById(inputDni).value;

        if (!dni) {
            alert("Ingrese DNI");
            return;
        }

        fetch('/registrador/buscar-persona?dni=' + dni)

            .then(response => response.json())

            .then(data => {

                let contenedor = document.getElementById(contenedorResultado);

                if (data.existe) {

                    contenedor.innerHTML = `
                <div class="alert alert-success">
                    ${data.persona.p_nombre} ${data.persona.s_nombre ?? ''}
                    ${data.persona.p_apellido} ${data.persona.s_apellido ?? ''}
                </div>

                <input type="hidden" name="${campoHidden}" value="${data.persona.id_persona}">
            `;

                } else {

                    contenedor.innerHTML = `
                <div class="alert alert-danger">
                    Persona no encontrada
                </div>
            `;

                }

            });

    }

    function seleccionarPadre(id, nombre) {

        document.getElementById('resultado_padre').innerHTML = `
        <div class="alert alert-success">
            Padre seleccionado: <b>${nombre}</b>
        </div>

        <input type="hidden" name="id_padre_fk" value="${id}">
    `;
    }

    function guardarPersona() {

        let form = document.getElementById("formPersona");

        let datos = new FormData(form);

        fetch('/registrador/personas', {
                method: 'POST',
                body: datos
            })

            .then(response => response.json())

            .then(data => {

                if (data.success) {

                    let contenedor = document.getElementById(contenedorDestino);

                    contenedor.innerHTML = `
                <div class="alert alert-success">
                    ${data.persona.p_nombre} ${data.persona.p_apellido}
                </div>

                <input type="hidden" name="${campoDestino}" value="${data.persona.id_persona}">
            `;

                    bootstrap.Modal.getInstance(document.getElementById('modalPersona')).hide();

                }

            });

    }
</script>
