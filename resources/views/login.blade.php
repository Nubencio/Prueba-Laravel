<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema Rifa Laravel</title>
</head>
<body style="font-family: Arial, sans-serif; max-width: 400px; margin: 50px auto;">
    <h2>Acceso al Sistema (Laravel MVC)</h2>

    @if ($errors->any())
        <p style="color: red;">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <label>Usuario:</label><br>
        <input type="text" name="usuario" required style="width: 100%; margin-bottom: 10px;"><br>

        <label>Contraseña:</label><br>
        <input type="password" name="clave" required style="width: 100%; margin-bottom: 10px;"><br>

        <label>CAPTCHA: ¿Cuánto es {{ $num1 }} + {{ $num2 }}?</label><br>
        <input type="number" name="captcha" required style="width: 100%; margin-bottom: 15px;"><br>

        <button type="submit" style="padding: 8px 16px;">Ingresar</button>
    </form>
</body>
</html>