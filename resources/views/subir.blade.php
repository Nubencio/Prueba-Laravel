<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Subir Comprobante</title>
</head>
<body style="font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto;">
    <h2>Subir Comprobante de Pago</h2>

    @if (session('exito'))
        <p style="color: green;">{{ session('exito') }}</p>
    @endif

    @if ($errors->any())
        <p style="color: red;">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('subir.post') }}" enctype="multipart/form-data">
        @csrf
        <input type="file" name="comprobante" required><br><br>
        <button type="submit">Subir Archivo</button>
    </form>

    <p style="margin-top: 25px;"><a href="{{ route('panel') }}">← Volver al Panel</a></p>
</body>
</html>