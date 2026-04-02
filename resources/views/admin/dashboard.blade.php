@extends('layouts.dashboard-admin')
@section('title', 'Panel de Control')
@section('content')
    <h3 class="panel-title">Panel de Usuarios</h3>
    <div class="search-container">
        <input type="text" placeholder="Ingrese DNI...">
        <button class="btn-blue-search">🔍</button>
    </div>

    <h4 class="section-title">Datos Generales</h4>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="card-blue-head">POBLACIÓN</div>
            <div class="card-white-body">👥 1202 Hab.</div>
        </div>
        <div class="stat-card">
            <div class="card-blue-head">Varones</div>
            <div class="card-white-body">♂️ 448 Hab.</div>
        </div>
        <div class="stat-card">
            <div class="card-blue-head">Mujeres</div>
            <div class="card-white-body">♀️ 586 Hab.</div>
        </div>
    </div>
    <h4 class="section-title">Actas</h4>
    <div class="stats-grid">
        <div class="stat-card">
            <div class="card-blue-head">Nacimiento</div>
            <div class="card-white-body">👥 {{ $nacimientos }} actas</div>
        </div>
        <div class="stat-card">
            <div class="card-blue-head">Matrimonio</div>
            <div class="card-white-body">♂️ {{ $matrimonios }} actas</div>
        </div>
        <div class="stat-card">
            <div class="card-blue-head">Defunción</div>
            <div class="card-white-body">♀️ {{ $defunciones }} actas</div>
        </div>
    </div>

    <h4 class="section-title">Actividad Reciente</h4>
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


    {{--
     <div id="loader" class="loader-container">
         <div class="spinner-border text-primary" role="status"></div>
         <p class="mt-3">Sistema de Registro Civil
             Inicializando plataforma...</p>
     </div>

     <div id="contenido" style="display:none;">
         <div class="d-flex">

             @include('components.sidebar')

             <div class="flex-grow-1">

                 @include('components.topbar')

                 <main class="p-3 ">
                     <h4>Panel de Control</h4>
                     <div class="row g-3 mt-2">

                         <div class="col-md-3">

                             <div class="card shadow-sm">

                                 <div class="card-body">

                                     <h6 class="text-muted">Nacimientos registrados</h6>

                                     <h3>{{ $nacimientos }}</h3>

                                     <i class="bi bi-person-plus text-success"></i>

                                 </div>

                             </div>

                         </div>

                         <div class="col-md-3">

                             <div class="card shadow-sm">

                                 <div class="card-body">

                                     <h6 class="text-muted">Matrimonios</h6>

                                     --}}{{-- <h3>{{ $matrimonios }}</h3> --}}{{--

                                     <i class="bi bi-heart text-danger"></i>

                                 </div>

                             </div>

                         </div>

                         <div class="col-md-3">

                             <div class="card shadow-sm">

                                 <div class="card-body">

                                     <h6 class="text-muted">Defunciones</h6>

                                     --}}{{-- <h3>{{ $defunciones }}</h3> --}}{{--

                                     <i class="bi bi-file-earmark-x text-dark"></i>

                                 </div>

                             </div>

                         </div>

                         <div class="col-md-3">

                             <div class="card shadow-sm">

                                 <div class="card-body">

                                     <h6 class="text-muted">Registradores</h6>

                                     <h3>{{ $usuarios }}</h3>

                                     <i class="bi bi-people text-primary"></i>

                                 </div>

                             </div>

                         </div>

                     </div>
                 </main>

             </div>

         </div>
     </div>
     --}}
    <script>
        window.onload = function() {

            setTimeout(function() {

                document.getElementById("loader").style.display = "none";
                document.getElementById("contenido").style.display = "block";

            }, 2000); // 5 segundos

        }
    </script>
@endsection
