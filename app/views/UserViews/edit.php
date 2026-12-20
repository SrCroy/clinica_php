<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clínica | Editar usuario</title>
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
                        <a class="nav-link text-white" href="#">Opción 2</a>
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
                <h2 class="h3 fw-bold text-success mb-1">Editar usuario</h2>
                <p class="text-muted mb-2">Modifica los datos del trabajador</p>
                <hr class="my-2">

                <form action="<?= URL_BASE ?>/panel/usuarios/edit/<?= (int) $usuario['id'] ?>" method="POST" class="col-12 col-xl-8">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label fw-semibold mb-1">Correo</label>
                            <input type="email" class="form-control" value="<?= htmlspecialchars($usuario['correo']) ?>" disabled>
                        </div>

                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold mb-1">Contraseña</label>
                            <input type="password" class="form-control" id="password" name="password" minlength="8" placeholder="Dejar vacío para no cambiar" autocomplete="new-password">
                        </div>

                        <div class="col-md-6">
                            <label for="nombre" class="form-label fw-semibold mb-1">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre"
                                   value="<?= htmlspecialchars($usuario['nombre']) ?>" maxlength="60" required>
                        </div>

                        <div class="col-md-6">
                            <label for="apellido" class="form-label fw-semibold mb-1">Apellido</label>
                            <input type="text" class="form-control" id="apellido" name="apellido"
                                   value="<?= htmlspecialchars($usuario['apellido'] ?? '') ?>" maxlength="60" required>
                        </div>

                        <div class="col-md-6">
                            <label for="edad" class="form-label fw-semibold mb-1">Edad</label>
                            <input type="number" class="form-control" id="edad" name="edad"
                                   value="<?= (int) ($usuario['edad'] ?? 0) ?>" min="18" max="100" required>
                        </div>

                        <div class="col-md-6">
                            <label for="telefono" class="form-label fw-semibold mb-1">Teléfono</label>
                            <input type="text" class="form-control" id="telefono" name="telefono"
                                   value="<?= htmlspecialchars($usuario['telefono']) ?>" maxlength="15" required>
                        </div>

                        <div class="col-md-6">
                            <label for="direccion" class="form-label fw-semibold mb-1">Dirección</label>
                            <input type="text" class="form-control" id="direccion" name="direccion"
                                   value="<?= htmlspecialchars($usuario['direccion']) ?>" maxlength="150" required>
                        </div>

                        <div class="col-md-6">
                            <label for="id_rol" class="form-label fw-semibold mb-1">Rol</label>
                            <select class="form-select" id="id_rol" name="id_rol" required>
                                <?php foreach ($rol as $r): ?>
                                    <option value="<?= (int) $r['id'] ?>"
                                        <?= $usuario['id_rol'] == $r['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($r['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12 d-flex gap-2">
                            <button type="submit" class="btn btn-success">Guardar cambios</button>
                            <a href="<?= URL_BASE ?>/panel/usuarios" class="btn btn-outline-secondary">Cancelar</a>
                        </div>

                    </div>
                </form>
            </main>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>