<!DOCTYPE html>
<html>
<head>
    <title>Editar Docente</title>
</head>
<body>
    <h1>Editar Docente</h1>

    <form action="{{ route('docentes.update', $docente->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nombre:</label>
        <input type="text" name="nombre" value="{{ old('nombre', $docente->nombre) }}"><br>

        <label>Apellido:</label>
        <input type="text" name="apellido" value="{{ old('apellido', $docente->apellido) }}"><br>

        <label>Correo:</label>
        <input type="email" name="correo" value="{{ old('correo', $docente->correo) }}"><br>

        <label>Teléfono:</label>
        <input type="text" name="telefono" value="{{ old('telefono', $docente->telefono) }}"><br>

        <label>Materia:</label>
        <input type="text" name="materia" value="{{ old('materia', $docente->materia) }}"><br><br>

        <button type="submit">Actualizar</button>
    </form>

    <br>
    <a href="{{ route('docentes.index') }}">← Volver</a>
</body>
</html>
