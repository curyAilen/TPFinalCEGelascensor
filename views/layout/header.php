<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>C.E.G. El Ascensor - Gimnasio de Trampolín</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f8f9fa;
        }
        .navbar {
            background-color: #1a1a1a;
        }
        .navbar-brand, .nav-link {
            color: #fff !important;
        }
        .nav-link:hover {
            color: #ffcc00 !important;
        }
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://upload.wikimedia.org/wikipedia/commons/6/63/2018-10-08_Gymnastics_at_2018_Summer_Youth_Olympics_%E2%80%93_Boys%27_Trampoline_Gymnastics_%E2%80%93_Qualification_%28Martin_Rulsch%29_058.jpg') no-repeat center center;
            background-size: cover;
            color: white;
            padding: 100px 0;
            text-align: center;
        }
        .footer {
            background-color: #1a1a1a;
            color: white;
            padding: 40px 0;
            margin-top: 50px;
        }
        .card-custom {
            border: none;
            transition: transform 0.3s;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .card-custom:hover {
            transform: translateY(-10px);
        }
        .btn-primary {
            background-color: #ffcc00;
            border-color: #ffcc00;
            color: #000;
            font-weight: bold;
        }
        .btn-primary:hover {
            background-color: #e6b800;
            border-color: #e6b800;
            color: #000;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?php echo URL_BASE; ?>home/index">C.E.G. EL ASCENSOR</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="<?php echo URL_BASE; ?>home/index">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo URL_BASE; ?>secciones/clases">Clases</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo URL_BASE; ?>secciones/miniascensor">Miniascensor</a></li>
                <li class="nav-item"><a class="nav-link" href="<?php echo URL_BASE; ?>secciones/cumpleanos">Cumpleaños</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link fw-bold text-warning" href="<?php echo URL_BASE; ?>admin/index">Admin</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo URL_BASE; ?>auth/logout">Cerrar Sesión</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo URL_BASE; ?>auth/login">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo URL_BASE; ?>auth/register">Registro</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
