<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="user-avatar-white">👤</div>
        <div class="header-text">
            <h3>SISREG</h3>
            <span>v.1.0</span>
        </div>
    </div>

    <nav class="sidebar-menu">
        <ul>
            {{--SOLO ADMINISTRADOR--}}
            @if(auth()->user()->rol?->nombre == 'Administrador')
                <li>
                    <a href="{{route('admin.dashboard')}}" style="text-decoration: none; color:white">
                        <span class="icon">🏠</span>
                        <span class="text">Inicio</span>
                    </a>
                </li>
            @else
                <li>
                    <a href="{{route('registrador.dashboard')}}" class="text" style="text-decoration: none">
                        <span class="icon">🏠</span>
                        <span class="text">Inicio</span>
                    </a>
                </li>
            @endif


            <li class="has-submenu" id="menu-nacimiento">
                <div class="menu-item-main" onclick="toggleSubmenu('menu-nacimiento')">
                    <span class="icon">👶</span>
                    <span class="text">Nacimiento</span>
                    <span class="arrow">▼</span>
                </div>
                <ul class="submenu">
                    <li><a href="{{route('registrador.nacimiento.index')}}">Registro Nacimiento</a></li>
                    <li><a href="#">Registro Acta</a></li>
                </ul>
            </li>

            <li class="has-submenu" id="menu-matrimonio">
                <div class="menu-item-main" onclick="toggleSubmenu('menu-matrimonio')">
                    <span class="icon">💍</span>
                    <span class="text">Matrimonio</span>
                    <span class="arrow">▼</span>
                </div>
                <ul class="submenu">
                    <li><a href="#">Inscripción</a></li>
                    <li><a href="#">Celebración</a></li>
                </ul>
            </li>

            <li class="has-submenu" id="menu-defuncion">
                <div class="menu-item-main" onclick="toggleSubmenu('menu-defuncion')">
                    <span class="icon">✝️</span>
                    <span class="text">Defunción</span>
                    <span class="arrow">▼</span>
                </div>
                <ul class="submenu">
                    <li><a href="#">Registro Defunción</a></li>
                    <li><a href="#">Certificados</a></li>
                </ul>
            </li>
            <!-- <hr class="sidebar-divider"> -->
            {{--SOLO ADMINISTRADOR--}}
            @if(auth()->user()->rol?->nombre == 'Administrador')
                <a href="{{route('admin.usuarios.index')}}" style="text-decoration: none; color:white">
                    <li>
                        <span class="icon">👤</span>
                        <span class="text">Personal</span>
                    </li>
                </a>
                <li><span class="icon">🎖️</span>
                    <span class="text">Alcaldes</span>
                </li>
            @endif
        </ul>
    </nav>
</aside>
