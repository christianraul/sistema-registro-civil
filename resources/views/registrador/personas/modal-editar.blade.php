@foreach ($personas as $persona)
    <div class="modal fade" id="modalEditar2{{ $persona->id_persona }}" tabindex="-1">

        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Editar Usuario</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <form action="{{ route('registrador.personas.update', $persona->id_persona) }}" method="POST">

                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="mb-2"><b>Tipo de DNI</b></label>
                            <select name="id_genero_fk" class="form-control">

                                @foreach ($tipoDNI as $tipo)
                                    <option value="{{ $tipo->id_tipodni }}"
                                        @if ($persona->id_tipodni_fk == $tipo->tipo_dni) selected @endif>

                                        {{ $tipo->tipo_dni }}

                                    </option>
                                @endforeach

                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="mb-2"><b>DNI</b></label>
                            <input type="text" name="dni" pattern="[0-9]+" inputmode="numeric" maxlength="8"
                                value="{{ $persona->dni }}" class="form-control" required>
                            @error('dni')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="mb-2"><b>Primer nombre</b></label>
                            <input type="text" name="p_nombre" value="{{ $persona->p_nombre }}" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="mb-2"><b>Segundo Nombre</b></label>
                            <input type="text" name="s_nombre" value="{{ $persona->s_nombre }}" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="mb-2"><b>Primer Apellido</b></label>
                            <input type="text" name="p_apellido" value="{{ $persona->p_apellido }}"
                                class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="mb-2"><b>Segundo Apellido</b></label>
                            <input type="text" name="s_apellido" value="{{ $persona->s_apellido }}"
                                class="form-control">
                        </div>
                        <label class="mb-2"><b>Fecha de Nacimiento</b></label>

                        <input type="date" name="fecha_nacimiento" class="form-control"
                            value="{{ $persona->fecha_nacimiento }}">
                        <div class="mb-3">
                            <label class="mb-2"><b>Genero</b></label>
                            <select name="id_genero_fk" class="form-control">

                                @foreach ($genero as $gen)
                                    <option value="{{ $gen->id_genero }}"
                                        @if ($persona->id_genero_fk == $gen->id_genero) selected @endif>

                                        {{ $gen->tipo_genero }}

                                    </option>
                                @endforeach

                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="mb-2"><b>Estado Civil</b></label>
                            <select name="id_estado_civil_fk" class="form-control">

                                @foreach ($estadoCivil as $estadoc)
                                    <option value="{{ $estadoc->id_estado_civil }}"
                                        @if ($persona->id_estado_civil_fk == $estadoc->tipo_estado_civil) selected @endif>

                                        {{ $estadoc->tipo_estado_civil }}

                                    </option>
                                @endforeach

                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="mb-2"><b>Nacionalidad</b></label>
                            <select name="id_nacionalidad" class="form-control">

                                @foreach ($nacionalidad as $nacio)
                                    <option value="{{ $nacio->id_nacionalidad }}"
                                        @if ($persona->id_nacionalidad_fk == $nacio->nombre_nacionalidad) selected @endif>

                                        {{ $nacio->nombre_nacionalidad }}

                                    </option>
                                @endforeach

                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="mb-2"><b>Estado</b></label>
                            <select name="id_estado_fk" class="form-control">

                                @foreach ($estado as $estadov)
                                    <option value="{{ $estadov->id_estado }}"
                                        @if ($persona->id_estado_fk == $estadov->id_estado) selected @endif>

                                        {{ $estadov->estado }}

                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-success">
                                Actualizar
                            </button>
                        </div>
                    </form>

                </div>

            </div>
        </div>
    </div>

@endforeach
