<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura</title>
    <link rel="stylesheet" href="{{ asset('bootstrap-5.3.7-dist/css/bootstrap.min.css') }}">
</head>
<body>

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h2 class="mb-0">Ingresar Datos de Factura</h2>
        </div>
        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="/factura">
                @csrf

                <div class="mb-3">
                    <label for="cliente" class="form-label">Nombre del cliente:</label>
                    <input type="text" id="cliente" name="cliente" class="form-control" value="{{ old('cliente') }}" required>
                </div>

                <div class="mb-3">
                    <label for="producto" class="form-label">Nombre del producto:</label>
                    <input type="text" id="producto" name="producto" class="form-control" value="{{ old('producto') }}" required>
                </div>

                <div class="mb-3">
                    <label for="cantidad" class="form-label">Cantidad:</label>
                    <input type="number" id="cantidad" name="cantidad" class="form-control" min="1" value="{{ old('cantidad') }}" required>
                </div>

                <div class="mb-3">
                    <label for="precio_unitario" class="form-label">Precio Unitario:</label>
                    <input type="number" step="0.01" id="precio_unitario" name="precio_unitario" class="form-control" min="0" value="{{ old('precio_unitario') }}" required>
                </div>

                <div class="mb-3">
                    <label for="iva" class="form-label">IVA (%):</label>
                    <input type="number" step="0.01" id="iva" name="iva" class="form-control" min="0" value="{{ old('iva') }}">
                </div>

                <button type="submit" class="btn btn-success">Calcular</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>
