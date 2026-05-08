<?php require_once 'app/views/layouts/header.php'; ?>

<h1>Bienvenido al Gestor de Alquiler de Vehículos</h1>
<p>Selecciona una opción para comenzar:</p>

<div class="cards">
    <a href="/taller_monolitico/vehiculo/index" class="card">
        <div class="icon">🚗</div>
        <h3>Vehículos</h3>
        <p>Gestionar vehículos disponibles</p>
    </a>
    <a href="/taller_monolitico/cliente/index" class="card">
        <div class="icon">👤</div>
        <h3>Clientes</h3>
        <p>Gestionar clientes registrados</p>
    </a>
    <a href="/taller_monolitico/reserva/index" class="card">
        <div class="icon">📋</div>
        <h3>Reservas</h3>
        <p>Gestionar reservas activas</p>
    </a>
    <a href="/taller_monolitico/historial/index" class="card">
        <div class="icon">📊</div>
        <h3>Historial</h3>
        <p>Ver todo el historial general</p>
    </a>
</div>

<?php require_once 'app/views/layouts/footer.php'; ?>