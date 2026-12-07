<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reserva de Números - Rifa</title>
</head>
<body style="font-family: Arial, sans-serif; max-width: 600px; margin: 40px auto;">
    <h2>Reserva de Números ($2.000 c/u)</h2>
    <p><strong>Números seleccionados:</strong> {{ count($numeros) > 0 ? implode(', ', $numeros) : 'Ninguno' }}</p>
    <p><strong>Cantidad:</strong> {{ count($numeros) }}</p>
    <p><strong>Total a pagar:</strong> ${{ number_format($total, 0, ',', '.') }}</p>

    <form method="POST" action="{{ route('rifa.accion') }}" style="display: inline;">
        @csrf
        <input type="hidden" name="accion" value="agregar">
        <button type="submit">Agregar Número (+)</button>
    </form>

    <form method="POST" action="{{ route('rifa.accion') }}" style="display: inline; margin-left: 10px;">
        @csrf
        <input type="hidden" name="accion" value="limpiar">
        <button type="submit">Limpiar Selección</button>
    </form>

    <p style="margin-top: 25px;"><a href="{{ route('panel') }}">← Volver al Panel</a></p>
</body>
</html>