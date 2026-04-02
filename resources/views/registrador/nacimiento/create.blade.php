@extends('layouts.app')

@section('content')
    <div class="d-flex">

        @include('components.sidebar')

        <div class="flex-grow-1">

            @include('components.topbar')

            <main class="p-4">

                <h4>Registro de Nacimiento</h4>

                <form method="POST" action="{{ route('nacimiento.store') }}">
                    @csrf

                    <h5>Datos del recién nacido</h5>

                    @include('forms.persona')

                    <h5>Datos del padre</h5>

                    @include('forms.persona')

                    <h5>Datos de la madre</h5>

                    @include('forms.persona')

                    <button class="btn btn-primary">
                        Guardar Acta
                    </button>

                </form>

            </main>

        </div>

    </div>
@endsection
