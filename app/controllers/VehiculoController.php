<?php

require_once 'app/models/Vehiculo.php';

class VehiculoController {

    private $model;

    public function __construct() {
        $this->model = new Vehiculo();
    }

    // Listar todos los vehículos
    public function index() {
        $vehiculos = $this->model->getAll();
        require_once 'app/views/vehiculos/index.php';
    }

    // Mostrar formulario de crear
    public function create() {
        require_once 'app/views/vehiculos/create.php';
    }

    // Guardar vehículo nuevo
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'marca'     => $_POST['marca'],
                'modelo'    => $_POST['modelo'],
                'anio'      => $_POST['anio'],
                'categoria' => $_POST['categoria'],
                'estado'    => $_POST['estado']
            ];
            if ($this->model->create($data)) {
                header('Location: /taller_monolitico/vehiculo/index');
            } else {
                echo "Error al guardar el vehículo";
            }
        }
    }

    // Mostrar formulario de editar
    public function edit() {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if ($id) {
            $vehiculo = $this->model->getById($id);
            require_once 'app/views/vehiculos/edit.php';
        }
    }

    // Actualizar vehículo
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $data = [
                'marca'     => $_POST['marca'],
                'modelo'    => $_POST['modelo'],
                'anio'      => $_POST['anio'],
                'categoria' => $_POST['categoria'],
                'estado'    => $_POST['estado']
            ];
            if ($this->model->update($id, $data)) {
                header('Location: /taller_monolitico/vehiculo/index');
            } else {
                echo "Error al actualizar el vehículo";
            }
        }
    }

    // Eliminar vehículo
    public function delete() {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if ($id) {
            if ($this->model->delete($id)) {
                header('Location: /taller_monolitico/vehiculo/index');
            } else {
                echo "Error al eliminar el vehículo";
            }
        }
    }
}