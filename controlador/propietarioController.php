<?php
require_once __DIR__ . "/../modelo/propietarioModel.php";

class PropietarioController {
    private $model;

    public function __construct() {
        $this->model = new PropietarioModel();
    }

    public function index() {
        $result = $this->model->getAll();
        require __DIR__ . "/../vistas/propietario/index.php";
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->create(
                $_POST['numero_cedula'],
                $_POST['primer_nombre'],
                $_POST['segundo_nombre'],
                $_POST['apellidos'],
                $_POST['direccion'],
                $_POST['telefono'],
                $_POST['ciudad']
            );
            header("Location: ?module=propietario&action=index");
            exit;
        }

        require __DIR__ . "/../vistas/propietario/create.php";
    }

    public function edit() {
        if (!isset($_GET['id'])) {
            header("Location: ?module=propietario&action=index");
            exit;
        }

        $id = $_GET['id'];
        $propietario = $this->model->getById($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update(
                $id,
                $_POST['numero_cedula'],
                $_POST['primer_nombre'],
                $_POST['segundo_nombre'],
                $_POST['apellidos'],
                $_POST['direccion'],
                $_POST['telefono'],
                $_POST['ciudad']
            );
            header("Location: ?module=propietario&action=index");
            exit;
        }

        require __DIR__ . "/../vistas/propietario/update.php";
    }

    public function delete() {
        if (isset($_GET['id'])) {
            $this->model->delete($_GET['id']);
            header("Location: ?module=propietario&action=index");
            exit;
        }
    }
}
?>
