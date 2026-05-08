<?php require_once 'app/views/layouts/header.php'; ?>

<h1>Editar Cliente</h1>

<div class="form-card">
    <form action="/taller_monolitico/cliente/update" method="POST">
        <input type="hidden" name="id" value="<?php echo $cliente['id']; ?>">
        <div class="form-group">
            <label>Nombre</label>
            <input type="text" name="nombre" value="<?php echo $cliente['nombre']; ?>" required>
        </div>
        <div class="form-group">
            <label>Teléfono</label>
            <input type="text" name="telefono" value="<?php echo $cliente['telefono']; ?>">
        </div>
        <div class="form-group">
            <label>Correo</label>
            <input type="email" name="correo" value="<?php echo $cliente['correo']; ?>">
        </div>
        <div class="form-group">
            <label>Número de Licencia</label>
            <input type="text" name="numero_licencia" value="<?php echo $cliente['numero_licencia']; ?>">
        </div>
        <button type="submit" class="btn btn-success">Actualizar</button>
        <a href="/taller_monolitico/cliente/index" class="btn btn-danger">Cancelar</a>
    </form>
</div>

<?php require_once 'app/views/layouts/footer.php'; ?>