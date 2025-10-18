<?php
$module = isset($_GET['module']) ? $_GET['module'] : null;
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

if ($module) {
    $file = __DIR__ . '/controlador/' . $module . 'Controller.php';
    if (file_exists($file)) {
        include_once $file;
        $class = $module . 'Controller';
        if (class_exists($class)) {
            $ctrl = new $class();
            if (method_exists($ctrl, $action)) {
                $ctrl->{$action}();
                exit;
            } else {
                echo "<h3>Acción no encontrada: $action</h3>";
                exit;
            }
        }
    } else {
        echo "<h3>Módulo no encontrado: $module</h3>";
        exit;
    }
}
?>

<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ACME - Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <h1 class="mb-4">ACME - Panel principal</h1>
  <div class="row">
    <div class="col-md-6">
      <div class="list-group">
        <a class="list-group-item list-group-item-action" href="?module=propietario&action=index">Propietarios</a>
        <a class="list-group-item list-group-item-action" href="?module=conductor&action=index">Conductores</a>
        <a class="list-group-item list-group-item-action" href="?module=marca&action=index">Marcas</a>
        <a class="list-group-item list-group-item-action" href="?module=vehiculo&action=index">Vehículos</a>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Instrucciones</h5>
          <p class="card-text">Haz clic en un módulo para administrar registros.</p>
          <p class="card-text"><small class="text-muted">Asegúrate de haber creado la base de datos <code>db_acme</code> con las tablas proporcionadas.</small></p>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>