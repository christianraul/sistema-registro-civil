<nav class="sidebar p-4 d-flex flex-column">
    <h4 class="mb-4 text-center">
        Registro Civil
    </h4>

    <ul class="nav flex-column gap-3">
        {{-- Solo administrador --}}
        @if(auth()->user()->rol?->nombre == 'Admin')
        <li>
            <a href="{{ route('admin.dashboard') }}" class="nav-link">
                <i class="bi bi-house-door-fill me-2"></i>Inicio
            </a>
        </li>
        @else
        <li>
            <a href="{{ route('registrador.dashboard') }}" class="nav-link">
                <i class="bi bi-house-door-fill me-2"></i>Inicio
            </a>
        </li>
        @endif

        <li>
            <a href=" {{ route('registrador.personas.index') }}" class="nav-link">
                <i class="bi bi-person-plus me-2"></i>Persona
            </a>
        </li>

        <li>
            <a href=" {{ route('registrador.nacimiento.index') }}" class="nav-link">
                <i class="bi bi-plus-circle me-2"></i>Nacimiento
            </a>
        </li>

        <li>
            <a href="{{-- {{ route('matrimonio.create') }} --}}" class="nav-link">
                <i class="bi bi-heart me-2"></i>Matrimonio
            </a>
        </li>

        <li>
            <a href="{{-- {{ route('defuncion.create') }} --}}" class="nav-link">
                <i class="bi bi-file-earmark-x me-2"></i>Defunción
            </a>
        </li>
        <hr>

        {{-- Solo administrador --}}
        @if(auth()->user()->rol?->nombre == 'Admin')

        <li>
            <a href="{{ route('admin.usuarios.index') }}"
               class="nav-link text-white {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
                <i class="bi bi-people me-2"></i>
                Registradores
            </a>
        </li>
        <li>
            <a href="{{-- {{ route('admin.usuarios.index') }} --}}"
               class="nav-link text-white {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text me-2"></i>
                Reportes
            </a>
        </li>
        @endif

    </ul>
</nav>
