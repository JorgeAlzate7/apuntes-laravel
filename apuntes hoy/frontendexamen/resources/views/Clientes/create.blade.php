<h2>Registrar cliente</h2>

<form action="{{ route('clientes.store') }}" method="POST">
    @csrf

    Cédula:
    <input type="text" name="cedula" required>

    Dirección:
    <input type="text" name="direccion" required>

    Teléfono:
    <input type="text" name="telefono" required>

    <button type="submit">Guardar</button>
</form>

<a href="{{ route('clientes.index') }}">Volver</a>
