<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Principal</title>
</head>
<body style="font-family: Arial, sans-serif; max-width: 600px; margin: 40px auto;">
    <h2>Bienvenido, {{ Auth::user()->name }}</h2>
    <p>Autenticado mediante el sistema nativo de sesiones y middleware <code>auth</code> de Laravel.</p>

    <ul>
        <li><a href="{{ route('rifa') }}">Reserva de números (Rifa $2.000)</a></li>
        <li><a href="{{ route('buscar') }}">Buscar participantes</a></li>
        <li><a href="{{ route('subir') }}">Subir comprobante</a></li>
        <li><a href="{{ route('archivos') }}">Ver archivos cargados</a></li>
    </ul>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" style="margin-top: 20px; color: red;">Cerrar sesión</button>
    </form>
</body>
</html>