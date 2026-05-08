<?php require_once 'app/views/layouts/header.php'; ?>

<h1>Nuevo Vehículo</h1>

<div class="form-card">
    <form action="/taller_monolitico/vehiculo/store" method="POST">
        <div class="form-group">
            <label>Marca</label>
            <input type="text" name="marca" required>
        </div>
        <div class="form-group">
            <label>Modelo</label>
            <input type="text" name="modelo" required>
        </div>
        <div class="form-group">
            <label>Año</label>
            <input type="number" name="anio" min="1900" max="2026" required>
        </div>
        <div class="form-group">
            <label>Categoría</label>
            <select name="categoria">
                <option value="sedan">Sedán</option>
                <option value="suv">SUV</option>
                <option value="pickup">Pickup</option>
                <option value="deportivo">Deportivo</option>
                <option value="furgoneta">Furgoneta</option>
            </select>
        </div>
        <div class="form-group">
            <label>Estado</label>
            <select name="estado">
                <option value="disponible">Disponible</option>
                <option value="alquilado">Alquilado</option>
                <option value="mantenimiento">Mantenimiento</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="/taller_monolitico/vehiculo/index" class="btn btn-danger">Cancelar</a>
    </form>
</div>

<?php require_once 'app/views/layouts/footer.php'; ?>