<?php

require_once 'app/models/Vehiculo.php';
require_once 'app/models/Cliente.php';
require_once 'app/models/Reserva.php';

class HistorialController {

    private $vehiculoModel;
    private $clienteModel;
    private $reservaModel;

    public function __construct() {
        $this->vehiculoModel = new Vehiculo();
        $this->clienteModel = new Cliente();
        $this->reservaModel = new Reserva();
    }

    public function index() {
        $vehiculos = $this->vehiculoModel->getAll();
        $clientes = $this->clienteModel->getAll();
        $reservas = $this->reservaModel->getAll();
        require_once 'app/views/historial.php';
    }

    public function buscar() {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        $tipo = isset($_GET['tipo']) ? $_GET['tipo'] : null;
        $resultado = null;

        if ($id && $tipo) {
            if ($tipo == 'vehiculo') {
                $resultado = $this->vehiculoModel->getById($id);
            } elseif ($tipo == 'cliente') {
                $resultado = $this->clienteModel->getById($id);
            } elseif ($tipo == 'reserva') {
                $resultado = $this->reservaModel->getById($id);
            }
        }

        $vehiculos = $this->vehiculoModel->getAll();
        $clientes = $this->clienteModel->getAll();
        $reservas = $this->reservaModel->getAll();
        require_once 'app/views/historial.php';
    }
}