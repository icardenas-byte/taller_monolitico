<?php require_once 'app/views/layouts/header.php'; ?>

<h1>Vehículos</h1>
<a href="/taller_monolitico/vehiculo/create" class="btn btn-primary" style="margin-bottom: 20px;">+ Nuevo Vehículo</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Marca</th>
            <th>Modelo</th>
            <th>Año</th>
            <th>Categoría</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($vehiculos)): ?>
            <?php foreach ($vehiculos as $vehiculo): ?>
            <tr>
                <td><?php echo $vehiculo['id']; ?></td>
                <td><?php echo $vehiculo['marca']; ?></td>
                <td><?php echo $vehiculo['modelo']; ?></td>
                <td><?php echo $vehiculo['anio']; ?></td>
                <td><?php echo $vehiculo['categoria']; ?></td>
                <td>
                    <span class="estado-<?php echo $vehiculo['estado']; ?>">
                        <?php echo ucfirst($vehiculo['estado']); ?>
                    </span>
                </td>
                <td class="acciones">
                    <a href="/taller_monolitico/vehiculo/edit?id=<?php echo $vehiculo['id']; ?>" class="btn btn-warning">Editar</a>
                    <a href="/taller_monolitico/vehiculo/delete?id=<?php echo $vehiculo['id']; ?>" class="btn btn-danger" onclick="return confirm('¿Estás seguro?')">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7">No hay vehículos registrados.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<br>
<a href="/taller_monolitico/" class="btn btn-primary">⬅ Volver a Inicio</a>

<?php require_once 'app/views/layouts/footer.php'; ?>