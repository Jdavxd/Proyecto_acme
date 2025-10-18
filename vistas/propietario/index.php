<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Propietarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2 class="mb-4">Lista de Propietarios</h2>

    <a href="?module=propietario&action=create" class="btn btn-primary mb-3">Agregar Propietario</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Cédula</th>
                <th>Nombre Completo</th>
                <th>Dirección</th>
                <th>Teléfono</th>
                <th>Ciudad</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['id_propietario'] ?></td>
                    <td><?= $row['numero_cedula'] ?></td>
                    <td><?= $row['primer_nombre'] . " " . $row['segundo_nombre'] . " " . $row['apellidos'] ?></td>
                    <td><?= $row['direccion'] ?></td>
                    <td><?= $row['telefono'] ?></td>
                    <td><?= $row['ciudad'] ?></td>
                    <td>
                        <a href="?module=propietario&action=edit&id=<?= $row['id_propietario'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="?module=propietario&action=delete&id=<?= $row['id_propietario'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar propietario?')">Eliminar</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <a href="./" class="btn btn-secondary mt-3">Volver al inicio</a>
</body>
</html>
