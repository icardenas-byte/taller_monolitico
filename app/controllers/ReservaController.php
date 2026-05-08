<?php

require_once 'app/models/Reserva.php';
require_once 'app/models/Cliente.php';
require_once 'app/models/Vehiculo.php';

class ReservaController {

    private $model;
    private $clienteModel;
    private $vehiculoModel;

    public function __construct() {
        $this->model = new Reserva();
        $this->clienteModel = new Cliente();
        $this->vehiculoModel = new Vehiculo();
    }

    // Listar todas las reservas
    public function index() {
        $reservas = $this->model->getAll();
        require_once 'app/views/reservas/index.php';
    }

    // Mostrar formulario de crear
    public function create() {
        $clientes = $this->clienteModel->getAll();
        $vehiculos = $this->vehiculoModel->getDisponibles();
        require_once 'app/views/reservas/create.php';
    }

    // Guardar reserva nueva
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'cliente_id'   => $_POST['cliente_id'],
                'vehiculo_id'  => $_POST['vehiculo_id'],
                'fecha_inicio' => $_POST['fecha_inicio'],
                'fecha_fin'    => $_POST['fecha_fin'],
                'estado'       => 'activa'
            ];
            if ($this->model->create($data)) {
                header('Location: /taller_monolitico/reserva/index');
            } else {
                echo "Error al guardar la reserva";
            }
        }
    }

    // Actualizar estado de reserva
    public function updateEstado() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $estado = $_POST['estado'];
            if ($this->model->updateEstado($id, $estado)) {
                header('Location: /taller_monolitico/reserva/index');
            } else {
                echo "Error al actualizar el estado";
            }
        }
    }

    // Eliminar reserva
    public function delete() {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        if ($id) {
            if ($this->model->delete($id)) {
                header('Location: /taller_monolitico/reserva/index');
            } else {
                echo "Error al eliminar la reserva";
            }
        }
    }
}