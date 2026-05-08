<?php

require_once 'app/models/Cliente.php';
require_once 'app/models/Reserva.php';

class ClienteController {

    private $model;
    private $reservaModel;

    public function __construct() {
        $this->model = new Cliente();
        $this->reservaModel = new Reserva();
    }

    // Listar todos los clientes
    public function index() {
        $clientes = $this->model->getAll();
        require_once 'app/views/clientes/index.php';
    }

    // Ver detalle de un cliente
    public function show() {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if ($id) {
            $cliente = $this->model->getById($id);
            $reservas = $this->reservaModel->getByClienteId($id);
            require_once 'app/views/clientes/show.php';
        }
    }

    // Mostrar formulario de crear
    public function create() {
        require_once 'app/views/clientes/create.php';
    }

    // Guardar cliente nuevo
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'nombre'          => $_POST['nombre'],
                'telefono'        => $_POST['telefono'],
                'correo'          => $_POST['correo'],
                'numero_licencia' => $_POST['numero_licencia']
            ];
            if ($this->model->create($data)) {
                header('Location: /taller_monolitico/cliente/index');
            } else {
                echo "Error al guardar el cliente";
            }
        }
    }

    // Mostrar formulario de editar
    public function edit() {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if ($id) {
            $cliente = $this->model->getById($id);
            require_once 'app/views/clientes/edit.php';
        }
    }

    // Actualizar cliente
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $data = [
                'nombre'          => $_POST['nombre'],
                'telefono'        => $_POST['telefono'],
                'correo'          => $_POST['correo'],
                'numero_licencia' => $_POST['numero_licencia']
            ];
            if ($this->model->update($id, $data)) {
                header('Location: /taller_monolitico/cliente/index');
            } else {
                echo "Error al actualizar el cliente";
            }
        }
    }

    // Eliminar cliente
    public function delete() {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if ($id) {
            if ($this->model->delete($id)) {
                header('Location: /taller_monolitico/cliente/index');
            } else {
                echo "Error al eliminar el cliente";
            }
        }
    }
}