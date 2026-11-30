
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consultar cliente</title>
</head>
<body>

    <h1>Información del cleinte</h1>

    <p><strong>ID:</strong> {{ $teacher['id'] }}</p>

    <p><strong>Nombre:</strong> {{ $cliente['cedula'] }}</p>

    <p><strong>Apellido:</strong> {{ $cliente['direccion'] }}</p>

    <p><strong>Teléfono:</strong> {{ $cliente['telefono'] }}</p>

</body>
</html>