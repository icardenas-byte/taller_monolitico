<?php require_once 'app/views/layouts/header.php'; ?>

<h1>Editar Vehículo</h1>

<div class="form-card">
    <form action="/taller_monolitico/vehiculo/update" method="POST">
        <input type="hidden" name="id" value="<?php echo $vehiculo['id']; ?>">
        <div class="form-group">
            <label>Marca</label>
            <input type="text" name="marca" value="<?php echo $vehiculo['marca']; ?>" required>
        </div>
        <div class="form-group">
            <label>Modelo</label>
            <input type="text" name="modelo" value="<?php echo $vehiculo['modelo']; ?>" required>
        </div>
        <div class="form-group">
            <label>Año</label>
            <input type="number" name="anio" value="<?php echo $vehiculo['anio']; ?>" min="1900" max="2026" required>
        </div>
        <div class="form-group">
            <label>Categoría</label>
            <select name="categoria">
                <option value="sedan" <?php echo $vehiculo['categoria'] == 'sedan' ? 'selected' : ''; ?>>Sedán</option>
                <option value="suv" <?php echo $vehiculo['categoria'] == 'suv' ? 'selected' : ''; ?>>SUV</option>
                <option value="pickup" <?php echo $vehiculo['categoria'] == 'pickup' ? 'selected' : ''; ?>>Pickup</option>
                <option value="deportivo" <?php echo $vehiculo['categoria'] == 'deportivo' ? 'selected' : ''; ?>>Deportivo</option>
                <option value="furgoneta" <?php echo $vehiculo['categoria'] == 'furgoneta' ? 'selected' : ''; ?>>Furgoneta</option>
            </select>
        </div>
        <div class="form-group">
            <label>Estado</label>
            <select name="estado">
                <option value="disponible" <?php echo $vehiculo['estado'] == 'disponible' ? 'selected' : ''; ?>>Disponible</option>
                <option value="alquilado" <?php echo $vehiculo['estado'] == 'alquilado' ? 'selected' : ''; ?>>Alquilado</option>
                <option value="mantenimiento" <?php echo $vehiculo['estado'] == 'mantenimiento' ? 'selected' : ''; ?>>Mantenimiento</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Actualizar</button>
        <a href="/taller_monolitico/vehiculo/index" class="btn btn-danger">Cancelar</a>
    </form>
</div>

<?php require_once 'app/views/layouts/footer.php'; ?>