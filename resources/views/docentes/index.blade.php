<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Docentes</title>
    <link rel="stylesheet" href="{{ asset('css/docentes.css') }}">
</head>
<body>
    <div class="wrapper">
        <div class="card">
            <h1 class="title">📚 Gestión de Docentes</h1>

            <div class="top-bar">
                <a href="{{ route('docentes.create') }}" class="btn add">➕ Agregar Docente</a>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>Correo</th>
                            <th>Teléfono</th>
                            <th>Materia</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($docentes as $docente)
                            <tr>
                                <td>{{ $docente->id }}</td>
                                <td>{{ $docente->nombre }}</td>
                                <td>{{ $docente->apellido }}</td>
                                <td>{{ $docente->correo }}</td>
                                <td>{{ $docente->telefono }}</td>
                                <td>{{ $docente->materia }}</td>
                                <td class="actions">
                                    <a href="{{ route('docentes.edit', $docente->id) }}" class="btn edit">✏️ Editar</a>
                                    <form action="{{ route('docentes.destroy', $docente->id) }}" method="POST" class="inline-form" onsubmit="return confirmarEliminar()">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn delete">🗑️ Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="no-data">No hay docentes registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function confirmarEliminar() {
            return confirm('⚠️ ¿Seguro que deseas eliminar este docente?');
        }
    </script>
</body>
</html>
