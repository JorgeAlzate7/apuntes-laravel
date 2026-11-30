@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Vehículos</h2>

    <a href="{{ route('home') }}">Inicio</a>
    <a href="{{ route('coches.create') }}">Registrar coche</a>

    <table class="table">
        <tr>
            <th>Marca</th>
            <th>Modelo</th>
            <th>Color</th>
            <th>Precio</th>
            <th>Foto</th>
            <th>Acciones</th>
        </tr>

        @foreach($coches as $coche)
        <tr>
            <td>{{ $coche['marca'] }}</td>
            <td>{{ $coche['modelo'] }}</td>
            <td>{{ $coche['color'] }}</td>
            <td>{{ $coche['precio'] }}</td>
            
            <td>
                <img src="{{ $coche['foto'] }}" width="90">
            </td>
            <td>
                <a href="{{ route('coches.edit', $coche['id']) }}">Editar</a>

                <form action="{{ route('coches.destroy', $coche['id']) }}" method="POST">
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
