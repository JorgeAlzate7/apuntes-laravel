@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Clientes</h2>

    <a href="{{ route('home') }}">Inicio</a>
    <a href="{{ route('clientes.create') }}" class="btn btn-success">Registrar cliente</a>

    <table class="table">
        <tr>
            <th>Cédula</th>
            <th>Dirección</th>
            <th>Teléfono</th>
            <th>Acciones</th>
        </tr>

        @foreach($clientes as $cliente)
        <tr>
            <td>{{ $cliente['cedula'] }}</td>
            <td>{{ $cliente['direccion'] }}</td>
            <td>{{ $cliente['telefono'] }}</td>
            <td>
                <a href="{{ route('clientes.edit', $cliente['id']) }}">Editar</a>

                <form action="{{ route('clientes.destroy', $cliente['id']) }}" method="POST">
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
