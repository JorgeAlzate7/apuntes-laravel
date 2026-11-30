<!DOCTYPE html>
<html>
<head>
    <title>Concesionario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

    <h1>Concesionario Automotriz</h1>

    <a href="{{ route('clientes.index') }}" class="btn btn-primary">Clientes</a>
    <a href="{{ route('coches.index') }}" class="btn btn-success">Coches</a>
    <a href="{{ route('revisiones.index') }}" class="btn btn-warning">Revisiones</a>

</body>
</html>

