<?php
require_once __DIR__ . "/../modelo/vehiculoModel.php";

class VehiculoController {
    private $model;

    public function __construct() {
        $this->model = new VehiculoModel();
    }

    public function index() {
        $result = $this->model->getAll();
        require __DIR__ . "/../vistas/vehiculo/index.php";
    }

    public function create() {
    require_once __DIR__ . "/../modelo/marcaModel.php";
    require_once __DIR__ . "/../modelo/propietarioModel.php";
    require_once __DIR__ . "/../modelo/conductorModel.php";

    $marcaModel = new MarcaModel();
    $propietarioModel = new PropietarioModel();
    $conductorModel = new ConductorModel();

    $marcas = $marcaModel->getAll();
    $propietarios = $propietarioModel->getAll();
    $conductores = $conductorModel->getAll();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->create(
                $_POST['placa'],
                $_POST['color'],
                $_POST['nombre_tipo'],
                $_POST['id_marca'],
                $_POST['id_propietario'],
                $_POST['id_conductor']
            );
            header("Location: ?module=vehiculo&action=index");
            exit;
        }

        require __DIR__ . "/../vistas/vehiculo/create.php";
    }

    public function edit() {
         require_once __DIR__ . "/../modelo/marcaModel.php";
    require_once __DIR__ . "/../modelo/propietarioModel.php";
    require_once __DIR__ . "/../modelo/conductorModel.php";

    $marcaModel = new MarcaModel();
    $propietarioModel = new PropietarioModel();
    $conductorModel = new ConductorModel();

    $marcas = $marcaModel->getAll();
    $propietarios = $propietarioModel->getAll();
    $conductores = $conductorModel->getAll();
        if (!isset($_GET['id'])) {
            header("Location: ?module=vehiculo&action=index");
            exit;
        }

        $id = $_GET['id'];
        $vehiculo = $this->model->getById($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update(
                $id,
                $_POST['placa'],
                $_POST['color'],
                $_POST['nombre_tipo'],
                $_POST['id_marca'],
                $_POST['id_propietario'],
                $_POST['id_conductor']
            );
            header("Location: ?module=vehiculo&action=index");
            exit;
        }

        require __DIR__ . "/../vistas/vehiculo/update.php";
    }

    public function delete() {
        if (isset($_GET['id'])) {
            $this->model->delete($_GET['id']);
            header("Location: ?module=vehiculo&action=index");
            exit;
        }
    }

    public function report() {
    $result = $this->model->getAll(); 
    require __DIR__ . "/../vistas/vehiculo/reporte.php";
}
}
?>
