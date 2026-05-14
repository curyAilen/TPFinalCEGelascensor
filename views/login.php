<?php include 'layout/header.php'; ?>

<main class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow p-4 rounded-4">
                <div class="text-center mb-4">
                    <h2 class="fw-bold">Acceso Admin</h2>
                    <p class="text-muted">Ingresa tus credenciales</p>
                </div>

                <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form action="<?php echo URL_BASE; ?>auth/login" method="POST">
                    <div class="mb-3">
                        <label for="username" class="form-label">Usuario</label>
                        <input type="text" name="username" id="username" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2">Ingresar</button>
                </form>
                <div class="text-center mt-3">
                    <p>¿No tienes cuenta? <a href="<?php echo URL_BASE; ?>auth/register">Regístrate aquí</a></p>
                    <small class="text-muted">Credenciales admin: admin / admin</small>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'layout/footer.php'; ?>
