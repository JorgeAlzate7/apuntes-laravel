@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Revisiones técnicas</h2>

    <a href="{{ route('home') }}">Inicio</a>
    <a href="{{ route('revisiones.create') }}">Registrar revisión</a>

    <table class="table">
        <tr>
            <th>Código</th>
            <th>Aceite</th>
            <th>Filtro</th>
            <th>Frenos</th>
            <th>Coche</th>
            <th>Acciones</th>
        </tr>

        @foreach($revisiones as $revision)
        <tr>
            <td>{{ $revision['codigo'] }}</td>
            <td>{{ $revision['aceite'] ? 'Sí' : 'No' }}</td>
            <td>{{ $revision['filtro'] ? 'Sí' : 'No' }}</td>
            <td>{{ $revision['frenos'] ? 'Sí' : 'No' }}</td>
            <td>{{ $revision['coche']['marca'] ?? '' }}</td>
            <td>
                <a href="{{ route('revisiones.edit', $revision['id']) }}">Editar</a>

                <form action="{{ route('revisiones.destroy', $revision['id']) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button>Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
