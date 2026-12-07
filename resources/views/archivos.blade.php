<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Archivos Cargados</title>
</head>
<body style="font-family: Arial, sans-serif; max-width: 600px; margin: 40px auto;">
    <h2>Comprobantes Cargados</h2>

    @if (count($archivos) > 0)
        <ul>
            @foreach ($archivos as $archivo)
                <li>
                    <a href="{{ asset('storage/' . $archivo) }}" target="_blank">
                        {{ basename($archivo) }}
                    </a>
                </li>
            @endforeach
        </ul>
    @else
        <p>No hay comprobantes cargados todavía.</p>
    @endif

    <p style="margin-top: 25px;"><a href="{{ route('panel') }}">← Volver al Panel</a></p>
</body>
</html>