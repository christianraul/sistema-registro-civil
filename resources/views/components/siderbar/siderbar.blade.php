<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="user-avatar-white">
            <img src="{{asset('img/huella-dactilar.png')}}" alt="" srcset="">
        </div>
        <div class="header-text">
            <span class="titulo-sidebar-menu">Sistema de Registro Civil Municipal</span>

        </div>
    </div>

    <nav class="sidebar-menu">
        <ul>
            {{--SOLO ADMINISTRADOR--}}
            @if(auth()->user()->rol?->nombre == 'Administrador')
                <li>
                    <a href="{{route('admin.dashboard')}}" class="inicio-text-siderbar">
                        <span class="icon"><i class="bi bi-collection-fill"></i></span>
                        <span class="text-inicio">Inicio</span>
                    </a>
                </li>
            @else
                <li>
                    <a href="{{route('registrador.dashboard')}}" class="inicio-text-siderbar">
                        <span class="icon"><i class="bi bi-collection-fill"></i></span>
                        <span class="text">Inicio</span>
                    </a>
                </li>
            @endif

            <li class="has-submenu" id="menu-nacimiento">
                <div id="menu-item-main" class="text-siderbar">
                    <a href="{{route('admin.usuarios.index')}}" class="inicio-text-siderbar">
                        <span class="icon"><i class="bi bi-person-standing"></i></span>
                        <span class="text-inicio">Ciudadanos</span>
                    </a>
                </div>
                <ul class="submenu">
                    <li><a href="{{route('registrador.nacimiento.index')}}">Registro <br>Nacimiento</a></li>
                    <li><a href="#">Reporte Acta</a></li>
                </ul>
            </li>
            <li class="has-submenu" id="menu-nacimiento">
                <div id="menu-item-main" class="text-siderbar" onclick="toggleSubmenu('menu-nacimiento')">
                    <span class="icon"><i class="bi bi-person-heart"></i></span>
                    <span class="texto">Nacimiento</span>
                    <span class="arrow"><i class="bi bi-caret-down-fill"></i></span>
                </div>
                <ul class="submenu">
                    <li><a href="{{route('registrador.nacimiento.index')}}">Registro <br>Nacimiento</a></li>
                    <li><a href="#">Reporte Acta</a></li>
                </ul>
            </li>

            <li class="has-submenu" id="menu-matrimonio">
                <div id="menu-item-main" class="text-siderbar" onclick="toggleSubmenu('menu-matrimonio')">
                    <span class="icon"><i class="bi bi-heart-fill"></i></span>
                    <span class="texto">Matrimonio</span>
                    <span class="arrow"><i class="bi bi-caret-down-fill"></i></span>
                </div>
                <ul class="submenu">
                    <li><a href="#">Inscripción</a></li>
                    <li><a href="#">Celebración</a></li>
                </ul>
            </li>

            <li class="has-submenu" id="menu-defuncion">
                <div id="menu-item-main" class="text-siderbar" onclick="toggleSubmenu('menu-defuncion')">
                    <span class="icon"><i class="bi bi-archive-fill"></i></span>
                    <span class="texto">Defunción</span>
                    <span class="arrow"><i class="bi bi-caret-down-fill"></i></span>
                </div>
                <ul class="submenu">
                    <li><a href="#">Registro <br> Defunción</a></li>
                    <li><a href="#">Certificados</a></li>
                </ul>
            </li>
            <!-- <hr class="sidebar-divider"> -->
            {{--SOLO ADMINISTRADOR--}}
            @if(auth()->user()->rol?->nombre == 'Administrador')
                <li>
                    <a href="{{route('admin.usuarios.index')}}" class="inicio-text-siderbar">
                        <span class="icon"><i class="bi bi-people-fill"></i></span>
                        <span class="text-inicio">Personal</span>
                    </a>
                </li>
            @endif
        </ul>
    </nav>
</aside>
