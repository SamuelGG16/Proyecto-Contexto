<?php
/** @var array $contrato */
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Firmar Contrato</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/theme.css" />
  <style>
    .sideBarOriginal { background-color: #011736 !important; color: #ffffff; }
    .sideBarOriginal .nav-link { color: #ffffff; }
    .sideBarOriginal .nav-link:hover { background-color: #333333; }
    .sideBarOriginal .navbar-nav { display: none !important; }
    #preview-firma { max-height: 200px; object-fit: contain; }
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
              d="M8 0c-.69 0-1.843.265-2.928.56-1.11.3-2.229.655-2.887.87a1.54 1.54 0 0 0-1.044 1.262c-.596 4.477.787 7.795 2.465 9.99a11.8 11.8 0 0 0 2.517 2.453c.386.273.744.482 1.048.625.28.132.581.24.829.24s.548-.108.829-.24a7 7 0 0 0 1.048-.625 11.8 11.8 0 0 0 2.517-2.453c1.678-2.195 3.061-5.513 2.465-9.99a1.54 1.54 0 0 0-1.044-1.263 63 63 0 0 0-2.887-.87C9.843.266 8.69 0 8 0m2.146 5.146a.5.5 0 0 1 .708.708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 7.793z"/>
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
          <h3 class="fw-bold mb-0">Firmar Contrato</h3>
          <p class="text-muted mb-0">Revisa el contrato y sube tu firma</p>
        </div>
        <a href="index.php?controller=Contrato&action=listar" class="btn btn-outline-secondary">
          <i class="bi bi-arrow-left"></i> Cancelar
        </a>
      </div>
      <hr>

      <!-- Detalle del contrato -->
      <div class="card mb-4 shadow-sm">
        <div class="card-body">
          <h5 class="fw-bold"><?= htmlspecialchars($contrato['titulo_contrato']) ?></h5>
          <p class="text-muted mb-1"><strong>Proveedor:</strong> <?= htmlspecialchars($contrato['proveedor_contrato']) ?></p>
          <p class="text-muted mb-1"><strong>Estado:</strong> <?= htmlspecialchars($contrato['estado_contrato']) ?></p>
          <p class="text-muted mb-1"><strong>Fecha:</strong> <?= date("d/m/Y", strtotime($contrato['fecha_contrato'])) ?></p>
          <hr>
          <p><?= nl2br(htmlspecialchars($contrato['descripcion_contrato'])) ?></p>
        </div>
      </div>

      <!-- Formulario de firma -->
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="fw-bold mb-3"><i class="bi bi-pen"></i> Subir firma</h5>
          <form method="POST" action="index.php?controller=Contrato&action=procesarFirma" enctype="multipart/form-data">
            <input type="hidden" name="id_contrato" value="<?= $contrato['id_contrato'] ?>">

            <div class="mb-3">
              <label class="form-label fw-bold">Imagen de firma <span class="text-danger">*</span></label>
              <input type="file" class="form-control" name="imagen_firma" id="imagen_firma"
                     accept="image/png, image/jpeg" required>
              <small class="text-muted">Solo JPG o PNG. Esta imagen quedará registrada como tu firma oficial.</small>
            </div>

            <!-- Preview -->
            <div class="mb-3 d-none" id="contenedor-preview">
              <label class="form-label fw-bold">Vista previa:</label><br>
              <img id="preview-firma" src="" alt="Vista previa de la firma" class="border rounded p-2">
            </div>

            <div class="d-flex justify-content-end gap-2">
              <a href="index.php?controller=Contrato&action=listar" class="btn btn-outline-secondary">Cancelar</a>
              <button type="submit" class="btn btn-success">
                <i class="bi bi-pen"></i> Confirmar Firma
              </button>
            </div>
          </form>
        </div>
      </div>

    </div>
  </div>

  <script>
    document.getElementById('imagen_firma').addEventListener('change', function () {
      const file = this.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
          document.getElementById('preview-firma').src = e.target.result;
          document.getElementById('contenedor-preview').classList.remove('d-none');
        };
        reader.readAsDataURL(file);
      }
    });
  </script>
</body>
</html>