<?php require_once 'app/views/layouts/header.php'; ?>

<h1>Reservas</h1>
<a href="/taller_monolitico/reserva/create" class="btn btn-primary" style="margin-bottom: 20px;">+ Nueva Reserva</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Vehículo</th>
            <th>Fecha Inicio</th>
            <th>Fecha Fin</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($reservas)): ?>
            <?php foreach ($reservas as $reserva): ?>
            <tr>
                <td><?php echo $reserva['id']; ?></td>
                <td><?php echo $reserva['cliente_nombre']; ?></td>
                <td><?php echo $reserva['vehiculo_nombre']; ?></td>
                <td><?php echo $reserva['fecha_inicio']; ?></td>
                <td><?php echo $reserva['fecha_fin']; ?></td>
                <td>
                    <span class="estado-<?php echo $reserva['estado']; ?>">
                        <?php echo ucfirst($reserva['estado']); ?>
                    </span>
                </td>
                <td class="acciones">
                    <form action="/taller_monolitico/reserva/updateEstado" method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?php echo $reserva['id']; ?>">
                        <select name="estado">
                            <option value="activa" <?php echo $reserva['estado'] == 'activa' ? 'selected' : ''; ?>>Activa</option>
                            <option value="completada" <?php echo $reserva['estado'] == 'completada' ? 'selected' : ''; ?>>Completada</option>
                            <option value="cancelada" <?php echo $reserva['estado'] == 'cancelada' ? 'selected' : ''; ?>>Cancelada</option>
                        </select>
                        <button type="submit" class="btn btn-warning">Actualizar</button>
                    </form>
                    <a href="/taller_monolitico/reserva/delete?id=<?php echo $reserva['id']; ?>" class="btn btn-danger" onclick="return confirm('¿Estás seguro?')">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7">No hay reservas registradas.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<br>
<a href="/taller_monolitico/" class="btn btn-primary">⬅ Volver a Inicio</a>

<?php require_once 'app/views/layouts/footer.php'; ?>