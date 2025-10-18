<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Propietarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2>Lista de Vehiculos</h2>
    <a href="?module=vehiculo&action=create" class="btn btn-primary mb-3">Agregar Vehiculo</a>
    <a href="?module=vehiculo&action=report" class="btn btn-success mb-3">Generar Reporte</a>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Placa</th>
                <th>Color</th>
                <th>Tipo de vehiculo</th>
                <th>Marca de vehiculo</th>
                <th>Nombre del propietario</th>
                <th>Nombre del conductor</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['id_vehiculo'] ?></td>
                    <td><?= $row['placa'] ?></td>
                    <td><?= $row['color'] ?></td>
                    <td><?= $row['nombre_tipo'] ?></td>
                    <td><?= $row['nombre_marca'] ?></td>
                    <td><?= $row['nombre_propietario'] ?></td>
                    <td><?= $row['nombre_conductor'] ?></td>
                    <td>
                        <a href="?module=vehiculo&action=edit&id=<?= $row['id_vehiculo'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="?module=vehiculo&action=delete&id=<?= $row['id_vehiculo'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar vehiculo?')">Eliminar</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <a href="./" class="btn btn-secondary mt-3">Volver al inicio</a>
</body>
</html>
