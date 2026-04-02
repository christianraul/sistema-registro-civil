<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Sistema</title>

    {{-- Estilo para el login --}}


    <!-- Bootstrap CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    @stack('styles')
    <style>
        body {
            background-color: #e2e6ea;
        }

        .sidebar {
            background-color: #0047b3;
            min-height: 120vh;
            color: white;
        }

        .sidebar a,
        .sidebar .nav-link {
            color: #b0bbc7;
        }

        .sidebar a:hover,
        .sidebar .nav-link:hover {
            color: white;
        }

        .sidebar .active {
            color: white;
            font-weight: bold;
        }

        .topbar {
            background-color: #f8f9fa;
            height: 60px;
            display: flex;
            align-items: center;
            padding: 0 1rem;
            border-bottom: 1px solid #dee2e6;
        }

        .search-input {
            max-width: 300px;
            width: 100%;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #ced4da;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #6c757d;
            font-weight: bold;
            cursor: pointer;
        }

        .card {
            min-height: 150px;
        }

        .login-bg {
            background-color: #00205a;
        }

        .loader-container {
            position: fixed;
            width: 100%;
            height: 100vh;
            background: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }
    </style>
</head>

<body>
    @include('partials.navbar') <!-- Navbar opcional -->
    <div class="">
        @yield('content')
    </div>

    <!-- Bootstrap JS + Popper (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
