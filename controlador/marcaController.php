<?php
require_once __DIR__ . "/../modelo/marcaModel.php";

class MarcaController {
    private $model;

    public function __construct() {
        $this->model = new MarcaModel();
    }

    public function index() {
        $result = $this->model->getAll();
        require __DIR__ . "/../vistas/marca/index.php";
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->create(
                $_POST['nombre_marca']
            );
            header("Location: ?module=marca&action=index");
            exit;
        }

        require __DIR__ . "/../vistas/marca/create.php";
    }

    public function edit() {
        if (!isset($_GET['id'])) {
            header("Location: ?module=marca&action=index");
            exit;
        }

        $id = $_GET['id'];
        $marca = $this->model->getById($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update(
                $id,
                $_POST['nombre_marca']
            );
            header("Location: ?module=marca&action=index");
            exit;
        }

        require __DIR__ . "/../vistas/marca/update.php";
    }

    public function delete() {
        if (isset($_GET['id'])) {
            $this->model->delete($_GET['id']);
            header("Location: ?module=marca&action=index");
            exit;
        }
    }
}
?>
