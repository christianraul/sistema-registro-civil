@extends('layouts.dashboard-admin')
@section('title', 'Panel de Control')
@section('content')
    <p class="texto-presentacion-dashboard">Panel de Control</p>
    <p class="sub-texto-presentacion-dashboard">Bienvenido al Sistema de Registro Civil Municipal. <br>
        Aqui encontrará un resumen en tiempo real de los trámites
        y registros realizados durante la jornado de hoy.</p><br>

    <div class="stats-grid">
        <div class="stat-card-agregar">
            <div class="icon-agregar-dashboard"><i class="bi bi-plus-circle-fill"></i></div>
            <div class="card-white-body-agregar">Gestión de <br> Trámites</div>
            <div class="texto-tramite"><p>Inicie un nuevo proceso <br>administrativo hoy.</p></div>
            <div class="btn-body-agregar"><button type="submit">Nuevo Trámite</button></div>
        </div>
        <div class="stat-card-dashboard">
            <div class="icon-card"><i class="bi bi-person-heart"></i> <p class="texto-card">HOY</p></div>
            <div class="card-white-body-cantidad">{{ $nacimientos }}</div>
            <div class="card-white-body">Nacimientos </div>
            <div class="card-white-body-end">Actualizado hoy.</div>
        </div>
        <div class="stat-card-dashboard">
            <div class="icon-card"><i class="bi bi-heart-fill"></i> <p class="texto-card">HOY</p></div>
            <div class="card-white-body-cantidad">{{ $matrimonios }}</div>
            <div class="card-white-body">Matrimonios </div>
            <div class="card-white-body-end">Actualizado hoy.</div>
        </div>
        <div class="stat-card-dashboard">
            <div class="icon-card"><i class="bi bi-archive-fill"></i> <p class="texto-card">HOY</p></div>
            <div class="card-white-body-cantidad">{{ $defunciones }}</div>
            <div class="card-white-body">Defunciones </div>
            <div class="card-white-body-end">Actualizado hoy.</div>
        </div>
    </div>
    <div class="stats-grid-acciones">
        <div class="texto-acciones">
            <p class="texto-acciones-rapidas">Acciones Rápidas</p>
            <div class="stat-card-acciones">
                <ul class="nav-acciones">
                    <a href="" class="link-acciones">
                            <li class="nav-link-acciones">
                                <span class="icon-link-acciones"><i class="bi bi-person-fill-add"></i></span>
                                <span class="texto-link-acciones">Registro de  Ciudadano<br>
                                    <p class="subtexto-link-acciones">Alta de Nuevo Perfil Civil</p>
                                </span>
                            </li>
                    </a>
                    <a href="" class="link-acciones">
                        <li class="nav-link-acciones">
                            <span class="icon-link-acciones"><i class="bi bi-search"></i></span>
                            <span class="texto-link-acciones">Buscar Persona<br>
                                <p class="subtexto-link-acciones">Consulta de base de datos</p>
                            </span>
                        </li>
                    </a>
                    <a href="" class="link-acciones">
                        <li class="nav-link-acciones">
                            <span class="icon-link-acciones"><i class="bi bi-file-earmark-text-fill"></i></span>
                            <span class="texto-link-acciones">Generar Acta<br>
                                    <p class="subtexto-link-acciones">Emisión de certificados</p>
                                </span>
                        </li>
                    </a>
                </ul>
            </div>
        </div>
        <div class="texto-acciones">
            <p class="texto-acciones-rapidas">Actividades Recientes</p>
            <div class="stat-card-tabla">
                <div class="table-card">
                    <table class="main-table">
                        <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Tipo de Acta</th>
                            <th>Nombre / Titular</th>
                            <th>Registrador</th>
                            <th>Estado</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td>14/03/2026</td>
                            <td>Nacimiento</td>
                            <td>Jose Ivan Castro</td>
                            <td>Admin_01</td>
                            <td><span class="status-done">Activo</span></td>
                        </tr>
                        <tr>
                            <td>14/03/2026</td>
                            <td>Matrimonio</td>
                            <td>Cano & Ramos</td>
                            <td>Admin_02</td>
                            <td><span class="status-pending">Pendiente</span></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{--<div id="loader" class="loader-container">
        <div class="spinner-border text-primary" role="status"></div>
        <p class="mt-3">Sistema de Registro Civil - Inicializando plataforma...</p>
    </div>
    <div id="contenido" style="display: none;">
    </div>
    <script>
        window.onload = function() {

            setTimeout(function() {

                document.getElementById("loader").style.display = "none";
                document.getElementById("contenido").style.display = "block";

            }, 2000); // 5 segundos

        }
    </script>--}}
@endsection
