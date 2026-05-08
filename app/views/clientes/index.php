<?php require_once 'app/views/layouts/header.php'; ?>

<h1>Clientes</h1>
<a href="/taller_monolitico/cliente/create" class="btn btn-primary" style="margin-bottom: 20px;">+ Nuevo Cliente</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Correo</th>
            <th>Licencia</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($clientes)): ?>
            <?php foreach ($clientes as $cliente): ?>
            <tr>
                <td><?php echo $cliente['id']; ?></td>
                <td><?php echo $cliente['nombre']; ?></td>
                <td><?php echo $cliente['telefono']; ?></td>
                <td><?php echo $cliente['correo']; ?></td>
                <td><?php echo $cliente['numero_licencia']; ?></td>
                <td class="acciones">
                    <a href="/taller_monolitico/cliente/show?id=<?php echo $cliente['id']; ?>" class="btn btn-primary">Ver</a>
                    <a href="/taller_monolitico/cliente/edit?id=<?php echo $cliente['id']; ?>" class="btn btn-warning">Editar</a>
                    <a href="/taller_monolitico/cliente/delete?id=<?php echo $cliente['id']; ?>" class="btn btn-danger" onclick="return confirm('¿Estás seguro?')">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6">No hay clientes registrados.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<br>
<a href="/taller_monolitico/" class="btn btn-primary">⬅ Volver a Inicio</a>

<?php require_once 'app/views/layouts/footer.php'; ?>