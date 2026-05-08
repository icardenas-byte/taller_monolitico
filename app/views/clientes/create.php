<?php require_once 'app/views/layouts/header.php'; ?>

<h1>Nuevo Cliente</h1>

<div class="form-card">
    <form action="/taller_monolitico/cliente/store" method="POST">
        <div class="form-group">
            <label>Nombre</label>
            <input type="text" name="nombre" required>
        </div>
        <div class="form-group">
            <label>Teléfono</label>
            <input type="text" name="telefono">
        </div>
        <div class="form-group">
            <label>Correo</label>
            <input type="email" name="correo">
        </div>
        <div class="form-group">
            <label>Número de Licencia</label>
            <input type="text" name="numero_licencia">
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="/taller_monolitico/cliente/index" class="btn btn-danger">Cancelar</a>
    </form>
</div>

<?php require_once 'app/views/layouts/footer.php'; ?>