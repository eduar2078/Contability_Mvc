<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Inicio de Sesión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="card shadow-sm" style="width: 400px;">

            <div style="height: 4px; background: #0d6efd; border-radius: 8px 8px 0 0;"></div>

            <div class="card-body p-4">

                <div class="text-center mb-4">
                    <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3" style="width:52px;height:52px;">
                        <i class="bi bi-shield-lock-fill text-primary fs-4"></i>
                    </div>
                    <h5 class="fw-bold mb-0">Acceso al sistema</h5>
                    <small class="text-muted text-uppercase" style="font-size:.7rem;letter-spacing:.08em;">Panel de administracion</small>
                </div>

                <span class="badge rounded-pill mb-3 d-inline-flex align-items-center gap-1"
                      style="background:rgba(217,119,6,.1);color:#d97706;border:1px solid rgba(217,119,6,.25);font-size:.7rem;">
                    <i class="bi bi-exclamation-triangle-fill"></i> Modo prueba activo
                </span>

                <?php if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($error)): ?>
                    <div class="alert alert-danger d-flex align-items-center gap-2 py-2">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= APP_URL ?>?controller=User&action=login">

                    <div class="mb-3">
                        <label class="form-label small fw-medium text-muted">Usuario</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="bi bi-person text-muted"></i>
                            </span>
                            <input type="text" id="usuario" name="usuario"
                                   class="form-control border-start-0 ps-0"
                                   placeholder="Ingresa tu usuario"
                                   required autofocus autocomplete="username">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-medium text-muted">password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="bi bi-lock text-muted"></i>
                            </span>
                            <input type="password" id="password" name="password"
                                   class="form-control border-start-0 border-end-0 ps-0"
                                   placeholder="Ingresa su password"
                                   required autocomplete="current-password">
                            <button type="button" class="btn btn-light border border-start-0" id="eyeBtn">
                                <i class="bi bi-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Ingresar
                        </button>
                    </div>

                </form>

                <div class="d-flex align-items-center gap-2 my-3">
                    <hr class="flex-grow-1 my-0">
                    <small class="text-muted text-uppercase" style="font-size:.65rem;letter-spacing:.08em;white-space:nowrap;">credenciales de prueba</small>
                    <hr class="flex-grow-1 my-0">
                </div>

                <div class="rounded-3 overflow-hidden border">
                    <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom bg-light">
                        <small class="text-muted">Usuario</small>
                        <code class="border rounded px-2 py-1 bg-white" style="cursor:pointer;font-size:.8rem;"
                              data-fill="usuario" data-val="admin">Demo</code>
                    </div>
                    <div class="d-flex justify-content-between align-items-center px-3 py-2 bg-light">
                        <small class="text-muted">password</small>
                        <code class="border rounded px-2 py-1 bg-white" style="cursor:pointer;font-size:.8rem;"
                              data-fill="password" data-val="1234">123</code>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?php echo PATH_JS; ?>login.js"></script>
</body>

</html>