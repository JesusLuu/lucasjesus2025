<!DOCTYPE html>
<html>
<head>
    <title>Agregar Docente</title>
</head>
<body>
    <h1>Nuevo Docente</h1>
    <form action="{{ route('docentes.store') }}" method="POST">
        @csrf
        <label>Nombre:</label>
        <input type="text" name="nombre"><br>
        <label>Apellido:</label>
        <input type="text" name="apellido"><br>
        <label>Correo:</label>
        <input type="email" name="correo"><br>
        <label>Teléfono:</label>
        <input type="text" name="telefono"><br>
        <label>Materia:</label>
        <input type="text" name="materia"><br><br>
        <button type="submit">Guardar</button>
    </form>
    <br>
    <a href="{{ route('docentes.index') }}">← Volver</a>
</body>
</html>
