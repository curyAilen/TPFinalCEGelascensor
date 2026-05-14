<?php 
/** @var Clase[] $clases */
include __DIR__ . '/../../layout/header.php'; 
?>

<main class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Gestión de Clases</h2>
        <a href="<?php echo URL_BASE; ?>admin/create" class="btn btn-primary">+ Nueva Clase</a>
    </div>

    <div class="card shadow rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Horario</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($clases as $clase): ?>
                        <tr>
                            <td><?= $clase->id ?></td>
                            <td><strong><?= $clase->nombre ?></strong></td>
                            <td>
                                <span class="badge <?= $clase->tipo == 'Alto Rendimiento' ? 'bg-danger' : 'bg-success' ?>">
                                    <?= $clase->tipo ?>
                                </span>
                            </td>
                            <td><?= $clase->horario ?></td>
                            <td>
                                <a href="<?php echo URL_BASE; ?>admin/edit/<?= $clase->id ?>" class="btn btn-sm btn-outline-primary">Editar</a>
                                <a href="<?php echo URL_BASE; ?>admin/delete/<?= $clase->id ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Estás seguro de eliminar esta clase?')">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include __DIR__ . '/../../layout/footer.php'; ?>
