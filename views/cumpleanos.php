<?php include 'layout/header.php'; ?>

<section class="hero-section" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('<?php echo URL_BASE; ?>public/img/cumple.jpg') no-repeat center center; padding: 60px 0; background-size: cover;">
    <div class="container">
        <h1 class="display-4 fw-bold">Cumpleaños Gimnásticos</h1>
        <p class="lead">¡Una fiesta fuera de este mundo!</p>
    </div>
</section>

<main class="container my-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold">Celebra Saltando</h2>
        <p class="text-muted">Invitamos a todos a disfrutar de un momento único con amigos y familiares.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card card-custom h-100 p-3">
                <h4 class="fw-bold">Plan Salto Base</h4>
                <p>1 hora de salto libre + Sector de torta.</p>
                <h5 class="text-warning fw-bold">$Consultar</h5>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom h-100 p-3 border-warning" style="border: 2px solid;">
                <h4 class="fw-bold">Plan Aéreos</h4>
                <p>1.5 horas de salto + Animación + Merienda.</p>
                <h5 class="text-warning fw-bold">$Consultar</h5>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom h-100 p-3">
                <h4 class="fw-bold">Plan Pro Party</h4>
                <p>2 horas de salto + Clase express + Merienda completa.</p>
                <h5 class="text-warning fw-bold">$Consultar</h5>
            </div>
        </div>
    </div>

    <div class="mt-5 p-5 bg-dark text-white rounded-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h3 class="fw-bold">¿Listo para reservar?</h3>
                <p>Escríbenos para consultar fechas disponibles y presupuestos personalizados.</p>
            </div>
            <div class="col-md-4 text-md-end">
                <a href="#" class="btn btn-primary btn-lg">Contactar por WhatsApp</a>
            </div>
        </div>
    </div>
</main>

<?php include 'layout/footer.php'; ?>
