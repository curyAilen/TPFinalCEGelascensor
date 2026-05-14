<?php include 'layout/header.php'; ?>

<header class="hero-section">
    <div class="container">
        <h1 class="display-3 fw-bold mb-4">¡Eleva tu Diversión!</h1>
        <p class="lead mb-5">El mejor gimnasio de trampolines para todas las edades y niveles.</p>
        <a href="<?php echo URL_BASE; ?>secciones/clases" class="btn btn-primary btn-lg px-5">Ver Clases</a>
    </div>
</header>

<main class="container my-5">
    <div class="row text-center mb-5">
        <div class="col-md-4">
            <div class="card card-custom p-4 h-100">
                <div class="mb-3">
                    <img src="https://img.icons8.com/ios-filled/50/000000/gymnastics.png" alt="Clases">
                </div>
                <h3 class="fw-bold">Clases Pro</h3>
                <p>Entrenamiento de alto rendimiento y recreativo para perfeccionar tus saltos.</p>
                <a href="<?php echo URL_BASE; ?>secciones/clases" class="btn btn-outline-dark mt-auto">Saber más</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom p-4 h-100">
                <div class="mb-3">
                    <img src="https://img.icons8.com/ios-filled/50/000000/children.png" alt="Miniascensor">
                </div>
                <h3 class="fw-bold">Miniascensor</h3>
                <p>Un espacio seguro y divertido diseñado exclusivamente para los más pequeños.</p>
                <a href="<?php echo URL_BASE; ?>secciones/miniascensor" class="btn btn-outline-dark mt-auto">Saber más</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom p-4 h-100">
                <div class="mb-3">
                    <img src="https://img.icons8.com/ios-filled/50/000000/birthday-cake.png" alt="Cumpleaños">
                </div>
                <h3 class="fw-bold">Cumpleaños</h3>
                <p>Celebra tu día especial saltando con amigos y familiares en un momento inolvidable.</p>
                <a href="<?php echo URL_BASE; ?>secciones/cumpleanos" class="btn btn-outline-dark mt-auto">Saber más</a>
            </div>
        </div>
    </div>

    <section class="bg-white p-5 rounded-4 shadow-sm mb-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                
                <img src="https://images.unsplash.com/photo-1655842556539-db2d2099ded1?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="img-fluid rounded-4 shadow" alt="Trampoline">
            </div>
            <div class="col-md-6">
                <h2 class="fw-bold mb-4">Sobre C.E.G. El Ascensor</h2>
                <p class="text-muted">Somos pioneros en el entrenamiento de trampolín en la región. Nuestro objetivo es combinar el deporte de alto rendimiento con la recreación, brindando un ambiente seguro y profesional.</p>
                <p class="text-muted">Contamos con instalaciones de primer nivel y entrenadores certificados que te acompañarán en cada salto.</p>
            </div>
        </div>
    </section>
</main>

<?php include 'layout/footer.php'; ?>
