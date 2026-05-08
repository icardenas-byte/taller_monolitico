<?php require_once 'app/views/layouts/header.php'; ?>

<h1>Historial General</h1>

<!-- BUSCADOR -->
<div class="form-card" style="margin-bottom: 30px;">
    <form action="/taller_monolitico/historial/buscar" method="GET">
        <div style="display: flex; gap: 15px; align-items: flex-end;">
            <div class="form-group" style="margin-bottom: 0; flex: 1;">
                <label>Buscar por ID</label>
                <input type="number" name="id" placeholder="Ingresa el ID" value="<?php echo isset($_GET['id']) ? $_GET['id'] : ''; ?>">
            </div>
            <div class="form-group" style="margin-bottom: 0; flex: 1;">
                <label>Tipo</label>
                <select name="tipo">
                    <option value="vehiculo" <?php echo (isset($_GET['tipo']) && $_GET['tipo'] == 'vehiculo') ? 'selected' : ''; ?>>Vehículo</option>
                    <option value="cliente" <?php echo (isset($_GET['tipo']) && $_GET['tipo'] == 'cliente') ? 'selected' : ''; ?>>Cliente</option>
                    <option value="reserva" <?php echo (isset($_GET['tipo']) && $_GET['tipo'] == 'reserva') ? 'selected' : ''; ?>>Reserva</option>
                </select>
            </div>
            <div>
                <button type="submit" class="btn btn-primary">🔍 Buscar</button>
                <a href="/taller_monolitico/historial/index" class="btn btn-warning">Limpiar</a>
            </div>
        </div>
    </form>
</div>

<!-- RESULTADO BÚSQUEDA -->
<?php if (isset($resultado)): ?>
    <div class="form-card" style="margin-bottom: 30px;">
        <h2>Resultado de búsqueda</h2>
        <?php if ($resultado): ?>
            <?php if ($_GET['tipo'] == 'vehiculo'): ?>
                <table>
                    <thead><tr><th>ID</th><th>Marca</th><th>Modelo</th><th>Año</th><th>Categoría</th><th>Estado</th></tr></thead>
                    <tbody>
                        <tr>
                            <td><?php echo $resultado['id']; ?></td>
                            <td><?php echo $resultado['marca']; ?></td>
                            <td><?php echo $resultado['modelo']; ?></td>
                            <td><?php echo $resultado['anio']; ?></td>
                            <td><?php echo $resultado['categoria']; ?></td>
                            <td><span class="estado-<?php echo $resultado['estado']; ?>"><?php echo ucfirst($resultado['estado']); ?></span></td>
                        </tr>
                    </tbody>
                </table>
            <?php elseif ($_GET['tipo'] == 'cliente'): ?>
                <table>
                    <thead><tr><th>ID</th><th>Nombre</th><th>Teléfono</th><th>Correo</th><th>Licencia</th></tr></thead>
                    <tbody>
                        <tr>
                            <td><?php echo $resultado['id']; ?></td>
                            <td><?php echo $resultado['nombre']; ?></td>
                            <td><?php echo $resultado['telefono']; ?></td>
                            <td><?php echo $resultado['correo']; ?></td>
                            <td><?php echo $resultado['numero_licencia']; ?></td>
                        </tr>
                    </tbody>
                </table>
            <?php elseif ($_GET['tipo'] == 'reserva'): ?>
                <table>
                    <thead><tr><th>ID</th><th>Cliente</th><th>Vehículo</th><th>Fecha Inicio</th><th>Fecha Fin</th><th>Estado</th></tr></thead>
                    <tbody>
                        <tr>
                            <td><?php echo $resultado['id']; ?></td>
                            <td><?php echo $resultado['cliente_nombre']; ?></td>
                            <td><?php echo $resultado['vehiculo_nombre']; ?></td>
                            <td><?php echo $resultado['fecha_inicio']; ?></td>
                            <td><?php echo $resultado['fecha_fin']; ?></td>
                            <td><span class="estado-<?php echo $resultado['estado']; ?>"><?php echo ucfirst($resultado['estado']); ?></span></td>
                        </tr>
                    </tbody>
                </table>
            <?php endif; ?>
        <?php else: ?>
            <p style="color: red;">No se encontró ningún resultado con ese ID.</p>
        <?php endif; ?>
    </div>
<?php endif; ?>

<!-- VEHÍCULOS -->
<h2 style="margin-top: 30px; margin-bottom: 15px;">🚗 Vehículos</h2>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Marca</th>
            <th>Modelo</th>
            <th>Año</th>
            <th>Categoría</th>
            <th>Estado</th>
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
                <td><span class="estado-<?php echo $vehiculo['estado']; ?>"><?php echo ucfirst($vehiculo['estado']); ?></span></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6">No hay vehículos registrados.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- CLIENTES -->
<h2 style="margin-top: 40px; margin-bottom: 15px;">👤 Clientes</h2>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Correo</th>
            <th>Licencia</th>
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
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5">No hay clientes registrados.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- RESERVAS -->
<h2 style="margin-top: 40px; margin-bottom: 15px;">📋 Reservas</h2>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Vehículo</th>
            <th>Fecha Inicio</th>
            <th>Fecha Fin</th>
            <th>Estado</th>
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
                <td><span class="estado-<?php echo $reserva['estado']; ?>"><?php echo ucfirst($reserva['estado']); ?></span></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6">No hay reservas registradas.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<br>
<a href="/taller_monolitico/" class="btn btn-primary">⬅ Volver a Inicio</a>

<?php require_once 'app/views/layouts/footer.php'; ?>