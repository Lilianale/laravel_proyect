<!DOCTYPE html>
<html>
<head>
    <title>Formulario de Factura</title>
</head>
<body>
    <h1>Factura</h1>
    <form method="POST" action="/factura">
        @csrf
        <label>Nombre del cliente:</label><br>
        <input type="text" name="cliente" required><br><br>

        <label>Nombre del producto:</label><br>
        <input type="text" name="producto" required><br><br>

        <label>Cantidad de productos:</label><br>
        <input type="number" name="cantidad" min="1" required><br><br>

        <label>Precio unitario:</label><br>
        <input type="number" name="precio_unitario" step="0.01" required><br><br>

        <label>IVA (%):</label><br>
        <input type="number" name="iva" step="0.01" placeholder="12 (por defecto)"><br><br>

        <button type="submit">Calcular</button>
    </form>
</body>
</html>
