<!DOCTYPE html>
<html>
<head>
    <title>Concesionario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark p-3">
    <a class="navbar-brand" href="{{ route('home') }}">Concesionario</a>
    <a class="text-white" href="{{ route('clientes.index') }}">Clientes</a>
    <a class="text-white" href="{{ route('coches.index') }}">Coches</a>
    <a class="text-white" href="{{ route('revisiones.index') }}">Revisiones</a>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>
