<h2>Registrar revisión</h2>

<form action="{{ route('revisiones.store') }}" method="POST">
    @csrf

    Código:
    <input type="text" name="codigo" required>

    Aceite:
    <input type="checkbox" name="aceite" value="1">

    Filtro:
    <input type="checkbox" name="filtro" value="1">

    Frenos:
    <input type="checkbox" name="frenos" value="1">

    Coche:
    <select name="coche_id" required>
        @foreach($coches as $coche)
            <option value="{{ $coche['id'] }}">
                {{ $coche['marca'] }} - {{ $coche['modelo'] }}
            </option>
        @endforeach
    </select>

    <button type="submit">Guardar</button>
</form>
