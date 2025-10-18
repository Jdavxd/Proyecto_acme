<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Actualizar Vehículo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2>Actualizar Vehículo</h2>
    <form method="POST">
        <div class="row g-3">

            <div class="col-md-4">
                <label>Placa</label>
                <input type="text" name="placa" class="form-control" required 
                       value="<?= htmlspecialchars($vehiculo['placa']) ?>">
            </div>

            <div class="col-md-2">
                <label>Color</label>
                <input type="text" name="color" class="form-control" required 
                       value="<?= htmlspecialchars($vehiculo['color']) ?>">
            </div>

            <div class="col-md-2">
                <label>Tipo de vehículo</label>
                <select name="nombre_tipo" class="form-control" required>
                    <option value="">Selecciona un tipo</option>
                    <option value="particular" <?= $vehiculo['nombre_tipo'] === 'particular' ? 'selected' : '' ?>>Particular</option>
                    <option value="publico" <?= $vehiculo['nombre_tipo'] === 'publico' ? 'selected' : '' ?>>Público</option>
                </select>
            </div>

            <div class="col-md-2">
                <label>Marca</label>
                <select name="id_marca" class="form-control" required>
                    <option value="">Selecciona una marca</option>
                    <?php while($row = $marcas->fetch_assoc()): ?>
                        <option value="<?= $row['id_marca'] ?>" 
                            <?= $row['id_marca'] == $vehiculo['id_marca'] ? 'selected' : '' ?>>
                            <?= $row['nombre_marca'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label>Propietario</label>
                <select name="id_propietario" class="form-control" required>
                    <option value="">Selecciona un propietario</option>
                    <?php while($row = $propietarios->fetch_assoc()): ?>
                        <option value="<?= $row['id_propietario'] ?>"
                            <?= $row['id_propietario'] == $vehiculo['id_propietario'] ? 'selected' : '' ?>>
                            <?= $row['primer_nombre'] . " " . $row['segundo_nombre'] . " " . $row['apellidos'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label>Conductor</label>
                <select name="id_conductor" class="form-control" required>
                    <option value="">Selecciona un conductor</option>
                    <?php while($row = $conductores->fetch_assoc()): ?>
                        <option value="<?= $row['id_conductor'] ?>"
                            <?= $row['id_conductor'] == $vehiculo['id_conductor'] ? 'selected' : '' ?>>
                            <?= $row['primer_nombre'] . " " . $row['segundo_nombre'] . " " . $row['apellidos'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-success">Actualizar</button>
            <a href="?module=vehiculo&action=index" class="btn btn-secondary">Volver</a>
        </div>
    </form>
</body>
</html>