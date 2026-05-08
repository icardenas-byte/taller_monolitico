<?php require_once 'app/views/layouts/header.php'; ?>

<h1>Detalle del Cliente</h1>

<div class="form-card">
    <table>
        <tr>
            <th>ID</th>
            <td><?php echo $cliente['id']; ?></td>
        </tr>
        <tr>
            <th>Nombre</th>
            <td><?php echo $cliente['nombre']; ?></td>
        </tr>
        <tr>
            <th>Teléfono</th>
            <td><?php echo $cliente['telefono']; ?></td>
        </tr>
        <tr>
            <th>Correo</th>
            <td><?php echo $cliente['correo']; ?></td>
        </tr>
        <tr>
            <th>Número de Licencia</th>
            <td><?php echo $cliente['numero_licencia']; ?></td>
        </tr>
    </table>

    <h2 style="margin-top: 30px;">Reservas del Cliente</h2>
    <?php if (!empty($reservas)): ?>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Vehículo</th>
                <th>Fecha Inicio</th>
                <th>Fecha Fin</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($reservas as $reserva): ?>
            <tr>
                <td><?php echo $reserva['id']; ?></td>
                <td><?php echo $reserva['vehiculo_nombre']; ?></td>
                <td><?php echo $reserva['fecha_inicio']; ?></td>
                <td><?php echo $reserva['fecha_fin']; ?></td>
                <td>
                    <span class="estado-<?php echo $reserva['estado']; ?>">
                        <?php echo ucfirst($reserva['estado']); ?>
                    </span>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>Este cliente no tiene reservas registradas.</p>
    <?php endif; ?>

    <br>
    <a href="/taller_monolitico/cliente/index" class="btn btn-warning">⬅ Volver a Clientes</a>
    <a href="/taller_monolitico/" class="btn btn-primary">⬅ Volver a Inicio</a>
</div>

<?php require_once 'app/views/layouts/footer.php'; ?>