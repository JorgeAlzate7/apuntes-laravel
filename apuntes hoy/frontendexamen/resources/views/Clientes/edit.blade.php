<h2>Editar cliente</h2>

<form action="{{ route('clientes.update', $cliente['id']) }}" method="POST">
    @csrf
    @method('PUT')

    Cédula:
    <input type="text" name="cedula" value="{{ $cliente['cedula'] }}" required>

    Dirección:
    <input type="text" name="direccion" value="{{ $cliente['direccion'] }}" required>

    Teléfono:
    <input type="text" name="telefono" value="{{ $cliente['telefono'] }}" required>

    <button type="submit">Actualizar</button>
</form>
