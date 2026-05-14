<?php include 'layout/header.php'; ?>

<section class="hero-section" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1596464716127-f2a82984de30?auto=format&fit=crop&q=80&w=1600') no-repeat center center; padding: 60px 0;">
    <div class="container">
        <h1 class="display-4 fw-bold">Miniascensor</h1>
        <p class="lead">Diversión segura para los más peques.</p>
    </div>
</section>

<main class="container my-5">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-4">¿Qué es el Miniascensor?</h2>
            <p>Es un sector diseñado exclusivamente para niños de 3 a 6 años. Entendemos que los más pequeños necesitan un entorno controlado y materiales específicos para desarrollar sus habilidades motoras mientras se divierten.</p>
            <ul class="list-group list-group-flush mb-4">
                <li class="list-group-item">✔️ Trampolines de baja tensión.</li>
                <li class="list-group-item">✔️ Supervisión constante de monitores.</li>
                <li class="list-group-item">✔️ Juegos didácticos sobre el trampolín.</li>
                <li class="list-group-item">✔️ Fomento del equilibrio y la coordinación.</li>
            </ul>
            <a href="<?php echo URL_BASE; ?>home/index" class="btn btn-primary">Volver al Inicio</a>
        </div>
        <div class="col-md-6">
            <img src="<?php echo URL_BASE; ?>public/img/miniascensor.png" class="img-fluid rounded-4 shadow" alt="Niños saltando">
        </div>
    </div>
</main>

<?php include 'layout/footer.php'; ?>
