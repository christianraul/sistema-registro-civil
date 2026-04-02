<header class="top-bar">
    <div class="top-left">
        <button class="hamburger" onclick="toggleSidebar()">☰</button>
        <span class="dashboard-label">DASHBOARD</span>
    </div>

    <div class="top-center">
        <span class="date-text">{{ now()->locale('es-PE')->isoFormat('dddd, D [de] MMMM [de] YYYY') }}</span>
    </div>

    <div class="top-right">
        <div class="admin-profile">
            <div class="admin-info">
                <strong>{{ auth()->user()->rol?->nombre ?? 'Sin rol' }}</strong>
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Cerrar Sesión
                </a>
                <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display:none;">
                    @csrf
                </form>
            </div>
            <div class="admin-icon-blue">👤</div>
        </div>
    </div>
</header>
