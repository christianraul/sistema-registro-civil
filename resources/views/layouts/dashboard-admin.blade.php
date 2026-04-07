<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard SISREG')</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard-portada.css') }}">
    <link rel="stylesheet" href="{{ asset('css/estilo-modal-usuario.css') }}">
    <link rel="stylesheet" href="{{ asset('css/alert-registro.css') }}">
    <link rel="stylesheet" href="{{ asset('css/paginacion-usuario.css') }}">
    <link rel="stylesheet" href="{{ asset('css/select2.min.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}"> --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body class="dashboard-body">

    {{-- Sidebar --}}
    @include('components.siderbar.siderbar')

    <div class="main-wrapper">

        {{-- Header --}}
        @include('components.navbar.nav-admin')

        {{-- Contenido dinámico --}}
        <main class="dashboard-content">
            @yield('content')
        </main>
        <div id="custom-toast"></div>
         @include('partials.footer') 
    </div>

    {{-- Scripts --}}
    <script src="{{ asset('js/dasdboard-admin.js') }}"></script>
    <script src="{{ asset('js/Jquery4.js') }}"></script>
    <script src="{{ asset('js/select2.min.js') }}"></script>
    <script src="{{ asset('js/datos-selector.js') }}"></script>
    {{-- <script src="{{asset('js/bootstrap.min.js')}}"></script> --}}
    <!--MODAL-->
    @stack('modals')
    <script src="{{ asset('js/modal-usuario.js') }}"></script>
    @stack('scripts')

</body>

</html>
