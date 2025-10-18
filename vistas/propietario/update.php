<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Propietario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2>Editar Propietario</h2>
    <form method="POST">
        <div class="row g-3">
            <div class="col-md-4">
                <label>Cédula</label>
                <input type="number" name="numero_cedula" value="<?= $propietario['numero_cedula'] ?>" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label>Primer Nombre</label>
                <input type="text" name="primer_nombre" value="<?= $propietario['primer_nombre'] ?>" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label>Segundo Nombre</label>
                <input type="text" name="segundo_nombre" value="<?= $propietario['segundo_nombre'] ?>" class="form-control">
            </div>
            <div class="col-md-6">
                <label>Apellidos</label>
                <input type="text" name="apellidos" value="<?= $propietario['apellidos'] ?>" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label>Dirección</label>
                <input type="text" name="direccion" value="<?= $propietario['direccion'] ?>" class="form-control">
            </div>
            <div class="col-md-6">
                <label>Teléfono</label>
                <input type="text" name="telefono" value="<?= $propietario['telefono'] ?>" class="form-control">
            </div>
            <div class="col-md-6">
                <label>Ciudad</label>
                <input type="text" name="ciudad" value="<?= $propietario['ciudad'] ?>" class="form-control">
            </div>
        </div>
        <button type="submit" class="btn btn-success mt-3">Actualizar</button>
        <a href="?module=propietario&action=index" class="btn btn-secondary mt-3">Volver</a>
    </form>
</body>
</html>
