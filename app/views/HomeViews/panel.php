<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clínica | Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-white">

    <div class="container-fluid">
        <div class="row min-vh-100">

            <!-- MENÚ IZQUIERDO -->
            <aside class="col-12 col-md-3 col-lg-2 bg-success text-white p-3 shadow-lg">
                <div class="text-center mb-4">
                    <h1 class="h3 fw-bold mb-1">Clínica</h1>
                    <p class="small mb-0 opacity-75">Panel de control</p>
                </div>

                <ul class="nav nav-pills flex-column gap-1">
                    <li class="nav-item">
                        <a class="nav-link active bg-white text-success fw-semibold" href="<?= URL_BASE?>/panel">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="<?= URL_BASE?>/panel/usuarios">Ver Usuarios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="<?=URL_BASE?>/panel/roles">Ver Roles</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="#">Opción 3</a>
                    </li>
                </ul>

                <hr class="border-white">

                <div class="d-grid">
                    <a href="<?= URL_BASE?>/logout" class="btn btn-outline-light">Cerrar sesión</a>
                </div>
            </aside>

            <!-- CONTENIDO CENTRAL -->
            <main class="col-12 col-md-9 col-lg-10 p-4">
                <h2 class="h3 fw-bold text-success mb-1">Título de la sección</h2>
                <p class="text-muted">Descripción de la sección</p>
                <hr>

            </main>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>