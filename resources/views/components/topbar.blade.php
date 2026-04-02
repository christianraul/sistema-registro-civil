<header class="topbar d-flex justify-content-between ">

    <form class="d-flex align-items-center">
         <b style="margin-right: 5px;">Bienvenido: </b> {{ auth()->user()->rol?->nombre ?? 'Sin rol' }}
    </form>

    <b>{{ \Carbon\Carbon::now()->isoFormat('dddd, D [de] MMMM [de] YYYY') }}</b>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-danger btn-sm">
            Cerrar Sesión
        </button>
    </form>

</header>
