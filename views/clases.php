<?php 
/** @var Clase[] $clases */
include 'layout/header.php'; 
?>

<section class="hero-section" style="padding: 60px 0;">
    <div class="container">
        <h1 class="display-4 fw-bold">Nuestras Clases</h1>
        <p class="lead">Entrenamiento adaptado a todos los niveles.</p>
    </div>
</section>

<main class="container my-5">
    <div class="row">
        <?php foreach($clases as $clase): ?>
            <div class="col-md-4 mb-4">
                <div class="card card-custom h-100">
                    <div class="card-body">
                        <span class="badge <?= $clase->tipo == 'Alto Rendimiento' ? 'bg-danger' : 'bg-success' ?> mb-3">
                            <?= $clase->tipo ?>
                        </span>
                        <h3 class="card-title fw-bold"><?= $clase->nombre ?></h3>
                        <p class="card-text text-muted"><?= $clase->descripcion ?></p>
                        <p class="card-text"><strong>Horario:</strong> <?= $clase->horario ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<?php include 'layout/footer.php'; ?>
