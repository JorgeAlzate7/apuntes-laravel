<h2>Editar revisión</h2>

<form action="{{ route('revisiones.update', $revision['id']) }}" method="POST">
    @csrf
    @method('PUT')

    Código:
    <input type="text" name="codigo" value="{{ $revision['codigo'] }}" required>

    Aceite:
    <input type="checkbox" name="aceite" value="1" {{ $revision['aceite'] ? 'checked' : '' }}>

    Filtro:
    <input type="checkbox" name="filtro" value="1" {{ $revision['filtro'] ? 'checked' : '' }}>

    Frenos:
    <input type="checkbox" name="frenos" value="1" {{ $revision['frenos'] ? 'checked' : '' }}>

    Coche:
    <select name="coche_id">
        @foreach($coches as $coche)
            <option value="{{ $coche['id'] }}" {{ $coche['id'] == $revision['coche_id'] ? 'selected' : '' }}>
                {{ $coche['marca'] }} - {{ $coche['modelo'] }}
            </option>
        @endforeach
    </select>

    <button type="submit">Actualizar</button>
</form>
