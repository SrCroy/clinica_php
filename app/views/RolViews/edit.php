<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clínica | Agregar usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media (min-width: 768px) {
            html, body { height: 100%; overflow: hidden; }
        }
    </style>
</head>
<body class="bg-white">

    <div class="container-fluid h-100">
        <div class="row h-100">

            <!-- MENÚ IZQUIERDO -->
            <aside class="col-12 col-md-3 col-lg-2 bg-success text-white p-3 shadow-lg">
                <div class="text-center mb-4">
                    <h1 class="h3 fw-bold mb-1">Clínica</h1>
                    <p class="small mb-0 opacity-75">Panel de control</p>
                </div>

                <ul class="nav nav-pills flex-column gap-1">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="<?= URL_BASE ?>/panel">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active bg-white text-success fw-semibold" href="<?= URL_BASE ?>/panel/usuarios">Ver usuarios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="<?= URL_BASE?>/panel/roles?>">Ver Roles</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="#">Opción 3</a>
                    </li>
                </ul>

                <hr class="border-white">

                <div class="d-grid">
                    <a href="<?= URL_BASE ?>/logout" class="btn btn-outline-light">Cerrar sesión</a>
                </div>
            </aside>

            <!-- CONTENIDO CENTRAL -->
            <main class="col-12 col-md-9 col-lg-10 p-4">
                <h2 class="h3 fw-bold text-success mb-1">Agregar usuario</h2>
                <p class="text-muted mb-2">Registra un nuevo trabajador</p>
                <hr class="my-2">

                <form action="<?=URL_BASE?>/panel/roles/edit/<?=$rol[0]['id']?>" method="POST" class="col-12 col-xl-8">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="nombre" class="form-label fw-semibold mb-1">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre"
                                   value="<?= htmlspecialchars($rol[0]['nombre']) ?>" maxlength="60" required>
                        </div>

                        <div class="col-12 d-flex gap-2">
                            <button type="submit" class="btn btn-success">Guardar rol</button>
                            <a href="<?= URL_BASE ?>/panel/roles" class="btn btn-outline-secondary">Cancelar</a>
                        </div>

                    </div>
                </form>
            </main>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>