<?php require_once 'app/views/layouts/header.php'; ?>

<h1>Nueva Reserva</h1>

<div class="form-card">
    <form action="/taller_monolitico/reserva/store" method="POST">
        <div class="form-group">
            <label>Cliente</label>
            <select name="cliente_id" required>
                <option value="">Selecciona un cliente</option>
                <?php foreach ($clientes as $cliente): ?>
                    <option value="<?php echo $cliente['id']; ?>">
                        <?php echo $cliente['nombre']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Vehículo Disponible</label>
            <select name="vehiculo_id" required>
                <option value="">Selecciona un vehículo</option>
                <?php foreach ($vehiculos as $vehiculo): ?>
                    <option value="<?php echo $vehiculo['id']; ?>">
                        <?php echo $vehiculo['marca'] . ' ' . $vehiculo['modelo'] . ' (' . $vehiculo['anio'] . ')'; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Fecha Inicio</label>
            <input type="date" name="fecha_inicio" required>
        </div>
        <div class="form-group">
            <label>Fecha Fin</label>
            <input type="date" name="fecha_fin" required>
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="/taller_monolitico/reserva/index" class="btn btn-danger">Cancelar</a>
    </form>
</div>

<?php require_once 'app/views/layouts/footer.php'; ?>