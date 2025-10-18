<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Vehículo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2>Agregar Vehículo</h2>
    <form method="POST">
        <div class="row g-3">

            <!-- Placa -->
            <div class="col-md-4">
                <label>Placa</label>
                <input type="text" name="placa" class="form-control" required>
            </div>

            <!-- Color -->
            <div class="col-md-2">
                <label>Color</label>
                <input type="text" name="color" class="form-control" required>
            </div>

            <!-- Tipo de Vehículo -->
            <div class="col-md-2">
                <label>Tipo de vehículo</label>
                <select name="nombre_tipo" class="form-control" required>
                    <option value="">Selecciona un tipo</option>
                    <option value="particular">Particular</option>
                    <option value="publico">Público</option>
                </select>
            </div>

            <!-- Marca -->
            <div class="col-md-2">
                <label>Marca</label>
                <select name="id_marca" class="form-control" required>
                    <option value="">Selecciona una marca</option>
                    <?php while($row = $marcas->fetch_assoc()): ?>
                        <option value="<?= $row['id_marca'] ?>"><?= $row['nombre_marca'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Propietario -->
            <div class="col-md-4">
                <label>Propietario</label>
                <select name="id_propietario" class="form-control" required>
                    <option value="">Selecciona un propietario</option>
                    <?php while($row = $propietarios->fetch_assoc()): ?>
                        <option value="<?= $row['id_propietario'] ?>">
                            <?= $row['primer_nombre'] . " " . $row['segundo_nombre'] . " " . $row['apellidos'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Conductor -->
            <div class="col-md-4">
                <label>Conductor</label>
                <select name="id_conductor" class="form-control" required>
                    <option value="">Selecciona un conductor</option>
                    <?php while($row = $conductores->fetch_assoc()): ?>
                        <option value="<?= $row['id_conductor'] ?>">
                            <?= $row['primer_nombre'] . " " . $row['segundo_nombre'] . " " . $row['apellidos'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

        </div>

        <!-- Botones -->
        <div class="mt-3">
            <button type="submit" class="btn btn-success">Guardar</button>
            <a href="?module=vehiculo&action=index" class="btn btn-secondary">Volver</a>
        </div>
    </form>
</body>
</html>
