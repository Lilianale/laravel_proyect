<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado Factura</title>
    <link rel="stylesheet" href="{{ asset('bootstrap-5.3.7-dist/css/bootstrap.min.css') }}">
</head>
<body>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h3 class="mb-0">Resultado de la Factura</h3>
        </div>

        <div class="card-body">
            <p><strong>Cliente:</strong> {{ $cliente }}</p>
            <p><strong>Producto:</strong> {{ $producto }}</p>
            <p><strong>Cantidad:</strong> {{ $cantidad }}</p>
            <p><strong>Precio unitario:</strong> ${{ number_format($precio_unitario, 2) }}</p>
            <p><strong>Subtotal:</strong> ${{ number_format($subtotal, 2) }}</p>
            <p><strong>IVA ({{ $iva }}%):</strong> ${{ number_format($ivaMonto, 2) }}</p>
            <p><strong>Total a pagar:</strong> <span class="fw-bold text-primary">${{ number_format($total, 2) }}</span></p>

            <a href="/factura" class="btn btn-secondary mt-3">Volver</a>
        </div>
    </div>
</div>

</body>
</html>
