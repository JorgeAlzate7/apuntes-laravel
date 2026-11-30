<h2>Editar coche</h2>

<form action="{{ route('coches.update', $coche['id']) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    Marca:
    <input type="text" name="marca" value="{{ $coche['marca'] }}" required>

    Modelo:
    <input type="text" name="modelo" value="{{ $coche['modelo'] }}" required>

    Color:
    <input type="text" name="color" value="{{ $coche['color'] }}" required>

    Precio:
    <input type="number" step="0.01" name="precio" value="{{ $coche['precio'] }}" required>

    <img src="{{ $coche['foto'] }}" width="100">

    Nueva fotografía:
    <input type="file" name="foto" accept="image/*">

    Cliente:
    <select name="cliente_id">
        @foreach($clientes as $cliente)
            <option value="{{ $cliente['id'] }}" {{ $cliente['id'] == $coche['cliente_id'] ? 'selected' : '' }}>
                {{ $cliente['cedula'] }}
            </option>
        @endforeach
    </select>

    <button type="submit">Actualizar</button>
</form>
