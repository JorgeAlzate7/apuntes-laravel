<h2>Registrar coche</h2>

<form action="{{ route('coches.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    Marca:
    <input type="text" name="marca" required>

    Modelo:
    <input type="text" name="modelo" required>

    Color:
    <input type="text" name="color" required>

    Precio:
    <input type="number" step="0.01" name="precio" required>

    Fotografía:
    <input type="file" name="foto" accept="image/*" required>

    Cliente:
    <select name="cliente_id" required>
        @foreach($clientes as $cliente)
            <option value="{{ $cliente['id'] }}">
                {{ $cliente['cedula'] }}
            </option>
        @endforeach
    </select>

    <button type="submit">Guardar</button>
</form>
