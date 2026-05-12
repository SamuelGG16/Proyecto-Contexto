<?php

/** @var array $contrato */
/** @var array $partes */
/** @var string|null $fechaFirma */
/** @var array|null $firma */
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Ver Contrato</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/theme.css" />
    <style>
        .sideBarOriginal {
            background-color: #011736 !important;
            color: #ffffff;
        }

        .sideBarOriginal .nav-link {
            color: #ffffff;
        }

        .sideBarOriginal .nav-link:hover {
            background-color: #333333;
        }

        .sideBarOriginal .navbar-nav {
            display: none !important;
        }
    </style>
</head>

<body>

    <!-- Sidebar solo logo -->
    <div>
        <div id="miniSidebar" class="sideBarOriginal">
            <div class="brand-logo">
                <a class="d-none d-md-flex align-items-center gap-2" href="index.php?controller=Contrato&action=listar">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-shield-fill-check" viewBox="0 0 16 16">
                        <path fill-rule="evenodd"
                            d="M8 0c-.69 0-1.843.265-2.928.56-1.11.3-2.229.655-2.887.87a1.54 1.54 0 0 0-1.044 1.262c-.596 4.477.787 7.795 2.465 9.99a11.8 11.8 0 0 0 2.517 2.453c.386.273.744.482 1.048.625.28.132.581.24.829.24s.548-.108.829-.24a7 7 0 0 0 1.048-.625 11.8 11.8 0 0 0 2.517-2.453c1.678-2.195 3.061-5.513 2.465-9.99a1.54 1.54 0 0 0-1.044-1.263 63 63 0 0 0-2.887-.87C9.843.266 8.69 0 8 0m2.146 5.146a.5.5 0 0 1 .708.708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 7.793z" />
                    </svg>
                    <span class="fw-bold fs-4">LegalContracts</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Contenido centrado -->
    <div id="content" class="position-relative h-100">
        <div class="container my-5" style="max-width: 900px;">

            <!-- Encabezado -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h3 class="fw-bold mb-0">Detalle del Contrato</h3>
                    <p class="text-muted mb-0">Información completa del contrato</p>
                </div>
                <a href="index.php?controller=Contrato&action=listar" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Volver
                </a>
            </div>
            <hr>

            <!-- Info general -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>ID:</strong> <?= $contrato['id_contrato'] ?></p>
                            <p><strong>Título:</strong> <?= htmlspecialchars($contrato['titulo_contrato']) ?></p>
                            <p><strong>Proveedor:</strong> <?= strtoupper(htmlspecialchars($contrato['proveedor_contrato'])) ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Estado:</strong>
                                <span class="badge <?= $contrato['estado_contrato'] == 'Borrador' ? 'bg-warning' : ($contrato['estado_contrato'] == 'Firmado' ? 'bg-success' : 'bg-primary') ?>">
                                    <?= $contrato['estado_contrato'] ?>
                                </span>
                            </p>
                            <p><strong>Fecha de creación:</strong> <?= date("d/m/Y", strtotime($contrato['fecha_contrato'])) ?></p>
                            <p><strong>Fecha de firma:</strong>
                                <?= $fechaFirma ? date("d/m/Y H:i", strtotime($fechaFirma)) : '<span class="text-muted">No firmado</span>' ?>
                            </p>
                            <p><strong>Fecha de validación:</strong>
                                <?= $contrato['fecha_validacion'] ? date("d/m/Y H:i", strtotime($contrato['fecha_validacion'])) : '<span class="text-muted">No validado</span>' ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Descripción -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3"><i class="bi bi-file-text"></i> Contenido del contrato</h5>
                    <p><?= nl2br(htmlspecialchars($contrato['descripcion_contrato'])) ?></p>
                </div>
            </div>

            <!-- Partes -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3"><i class="bi bi-people"></i> Partes del contrato</h5>
                    <?php if (!empty($partes)): ?>
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Nombre</th>
                                    <th>Rol</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($partes as $parte): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($parte['nombre_parte']) ?></td>
                                        <td><?= htmlspecialchars($parte['rol_parte']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="text-muted">No hay partes registradas.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Firma registrada -->
            <?php if ($firma): ?>
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3"><i class="bi bi-pen"></i> Firma registrada</h5>
                        <p><strong>Usuario firmante:</strong> <?= htmlspecialchars($firma['nombre_usuario']) ?></p>
                        <p class="text-muted"><strong>Fecha:</strong> <?= date("d/m/Y H:i", strtotime($firma['fecha_firma'])) ?></p>
                        <img src="src/assets/images/firmas/<?= $firma['imagen_firma'] ?>"
                            class="border rounded p-2" style="max-height:200px;" alt="Firma">
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
</body>

</html>