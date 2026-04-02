@extends('layouts.app-navbar')
{{--<link rel="stylesheet" href="{{ asset('css/login.css') }}"> --}}
@section('content')

    <main class="main-content">
        <div class="login-card">
            <div class="card-header-blue">
                <h3 class="titulo-login-title">Acceso Institucional</h3>
            </div>
            <div class="login-card-body">
                <div class="avatar-container">
                    <img src="{{asset('img/huella-dactilar.png')}}" alt="Mi Imagen"><br> <!-- <br> forza el salto -->
                    {{--<div class="user-avatar">👤</div>--}}
                </div>
                <div>
                    <span class="text-name" >Sistema de Registro Civil Municipal</span>
                </div>
                <form method="POST" action="{{ route('login.submit') }}">
                    @csrf
                    <div class="form-group">
                        <label for="email">Usuario</label>
                        <div class="input-with-icon">
                            <span class="icon"><i class="bi bi-person-fill"></i> </span>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="contraseña">Contraseña</label>
                        <div class="input-with-icon">
                            <span class="icon"><i class="bi bi-key-fill"></i></span>
                            <input type="password" name="password" id="password" required>
                        </div>
                    </div>

                    <div class="remember-me">
                        <input type="checkbox" id="recordar">
                        <label for="recordar">recordar contraseña</label>
                    </div>

                    <button class="btn-ingresar" type="submit">
                        <span class="login-icon-text">Iniciar Sesión <i class="bi bi-arrow-right-circle"></i></span>
                    </button>
                </form>
                @if ($errors->any())
                    <div style="background: #f8d7da; border-left: 5px solid #d9534f; padding: 10px; margin-top: 15px; border-radius: 4px;">
                        <ul style="list-style: none; margin: 0; padding: 0;">
                            @foreach ($errors->all() as $error)
                                <li style="color: #721c24; font-size: 13px; font-weight: bold; display: flex; align-items: center; gap: 5px;">
                                    <span style="font-size: 16px;">⚠️</span> {{ $error }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </main>

    <script src="{{ asset('js/login.js') }}"></script>

    {{-- portada de login --}}
   {{-- }} <div class="login-container">

        <div class="left">

            <h1>Bien<br>venido.</h1>

            <p>
                <b id="titulo-municipal"">Municipalidad Distrial del Alto</b>
            </p>

            <p>sistema Integrado de Registro Civil</p>

            <div class="social-buttons">
                <button class="facebook">Facebook</button>
                <button class="twitter">Twitter</button>
            </div>

        </div>

        <div class="right">

            <h2>Iniciar Sesion</h2>

            <div class="login-form">

                @if ($errors->any())
                    <div class="error-box">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}">
                    @csrf

                    <div class="input-group">
                        <label for="email"><b>Usuario</b></label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus>
                    </div>

                    <div class="input-group">
                        <label for="password"><b>Contraseña</b></label>
                        <input type="password" name="password" id="password" required>
                    </div>

                    <button type="submit" class="login-btn">
                        Ingresar
                    </button>

                </form>

        </div>

    </div>

    </div>



{{--
    <div class="container vh-100 d-flex justify-content-center align-items-center">
        <div class="row justify-content-center w-100">
            <div class="col-md-4">
                <div class="card shadow">
                    <div class="card-header login-bg text-white text-center">
                        <h3>Inicio de sesión</h3>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login.submit') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label"><b>Usuario</b></label>
                                <input type="email" class="form-control" name="email" id="email"
                                    value="{{ old('email') }}" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label"><b>Contraseña</b></label>
                                <input type="password" class="form-control" name="password" id="password" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Ingresar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}
@endsection
