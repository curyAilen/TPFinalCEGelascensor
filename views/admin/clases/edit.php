<?php 
/** @var Clase $clase */

include __DIR__ . '/../../layout/header.php'; 
?>

<main class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow p-4 rounded-4">
                <h2 class="fw-bold mb-4">Editar Clase</h2>
                
                <form action="<?php echo URL_BASE; ?>admin/edit/<?= $clase->id ?>" method="POST">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre de la Clase</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" value="<?= $clase->nombre ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="tipo" class="form-label">Tipo</label>
                        <select name="tipo" id="tipo" class="form-select">
                            <option value="Recreativa" <?= $clase->tipo == 'Recreativa' ? 'selected' : '' ?>>Recreativa</option>
                            <option value="Alto Rendimiento" <?= $clase->tipo == 'Alto Rendimiento' ? 'selected' : '' ?>>Alto Rendimiento</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="horario" class="form-label">Horario</label>
                        <input type="text" name="horario" id="horario" class="form-control" value="<?= $clase->horario ?>" required>
                    </div>
                    <div class="mb-4">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea name="descripcion" id="descripcion" class="form-control" rows="3" required><?= $clase->descripcion ?></textarea>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">Actualizar</button>
                        <a href="<?php echo URL_BASE; ?>admin/index" class="btn btn-outline-secondary px-4">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../../layout/footer.php'; ?>
