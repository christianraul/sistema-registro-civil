@extends('layouts.app')

@section('content')
    <div id="loader" class="loader-container">
        <div class="spinner-border text-primary" role="status"></div>
        <p class="mt-3">Sistema de Registro Civil
            Inicializando plataforma...</p>
    </div>

    <div class="d-flex">

        @include('components.sidebar')

        <div class="flex-grow-1">

           {{--  @include('components.topbar') --}}

            <main class="p-4 mb-2">
                <div id="contenido" style="display:none;">
                    <h4 class="mb-2">Panel del Registrador</h4>

                    <div class="row mt-3">

                        <div class="col-md-4 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <h5>Población</h5>
                                    <p>
                                    <h3>{{ $personas }}</h3>
                                    </p>
                                    <i class="bi bi-person-plus text-success"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <h5>Varones</h5>
                                    <p>
                                    <h3>{{ $varones }}</h3>
                                    </p>
                                    <i class="bi bi-gender-male"></i>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="card">
                                <div class="card-body">
                                    <h5>Mujeres</h5>
                                    <p>
                                    <h3>{{ $mujeres }}</h3>
                                    </p>
                                    <i class="bi bi-gender-female"></i>
                                </div>
                            </div>
                        </div>


                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5>Nacimientos</h5>
                                    <p>Registrar acta de nacimiento</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5>Matrimonios</h5>
                                    <p>Registrar matrimonio</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5>Defunciones</h5>
                                    <p>Registrar defunción</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </main>

        </div>
    </div>
    </div>
    <script>
        window.onload = function() {

            setTimeout(function() {

                document.getElementById("loader").style.display = "none";
                document.getElementById("contenido").style.display = "block";

            }, 2000); // 5 segundos

        }
    </script>
@endsection
