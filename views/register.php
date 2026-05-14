<?php include 'layout/header.php'; ?>

<main class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow p-4 rounded-4">
                <div class="text-center mb-4">
                    <h2 class="fw-bold">Registro de Usuario</h2>
                    <p class="text-muted">Crea una cuenta para acceder</p>
                </div>

                <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form action="<?php echo URL_BASE; ?>auth/register" method="POST">
                    <div class="mb-3">
                        <label for="username" class="form-label">Nombre de Usuario</label>
                        <input type="text" name="username" id="username" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2">Registrarse</button>
                </form>
                <div class="text-center mt-3">
                    <p>¿Ya tienes cuenta? <a href="<?php echo URL_BASE; ?>auth/login">Inicia sesión</a></p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'layout/footer.php'; ?>
