<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Buscar Participantes</title>
</head>
<body style="font-family: Arial, sans-serif; max-width: 700px; margin: 40px auto;">
    <h2>Buscar Participantes</h2>
    <form method="GET" action="{{ route('buscar') }}">
        <input type="text" name="q" value="{{ $query }}" placeholder="Nombre, apellido o correo..." required>
        <button type="submit">Buscar</button>
    </form>

    @if ($query !== '')
        <h3 style="margin-top: 20px;">Resultados para "{{ $query }}":</h3>
        @if (count($resultados) > 0)
            <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse;">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Correo</th>
                    <th>N° Rifa</th>
                </tr>
                @foreach ($resultados as $p)
                    <tr>
                        <td>{{ $p['id'] }}</td>
                        <td>{{ $p['nombre'] }}</td>
                        <td>{{ $p['apellido'] }}</td>
                        <td>{{ $p['correo'] }}</td>
                        <td>{{ $p['numero_rifa'] }}</td>
                    </tr>
                @endforeach
            </table>
        @else
            <p>No se encontraron participantes con ese criterio.</p>
        @endif
    @endif

    <p style="margin-top: 25px;"><a href="{{ route('panel') }}">← Volver al Panel</a></p>
</body>
</html>