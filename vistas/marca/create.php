<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar marca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2>Agregar marca</h2>
    <form method="POST">
        <div class="row g-3">
            <div class="col-md-4">
                <label>Marca de vehiculo</label>
                <input type="text" name="nombre_marca" class="form-control" required>
            </div>
        </div>
        <button type="submit" class="btn btn-success mt-3">Guardar</button>
        <a href="?module=marca&action=index" class="btn btn-secondary mt-3">Volver</a>
    </form>
</body>
</html>
