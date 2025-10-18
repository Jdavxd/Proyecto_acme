<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Marcas de vehiculos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">
    <h2 class="mb-4">Lista de marcas</h2>

    <a href="?module=marca&action=create" class="btn btn-primary mb-3">Agregar Marca</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['id_marca'] ?></td>
                    <td><?= $row['nombre_marca'] ?></td>
                    <td>
                        <a href="?module=marca&action=edit&id=<?= $row['id_marca'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="?module=marca&action=delete&id=<?= $row['id_marca'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar marca?')">Eliminar</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <a href="./" class="btn btn-secondary mt-3">Volver al inicio</a>
</body>
</html>
