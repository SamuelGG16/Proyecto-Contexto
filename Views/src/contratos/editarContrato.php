<?php
/** @var array $contrato */
/** @var array $partes */
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>Editar Contrato</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="../assets/css/theme.css" />
  <style>
    .sideBarOriginal { background-color: #011736 !important; color: #ffffff; }
    .sideBarOriginal .nav-link { color: #ffffff; }
    .sideBarOriginal .nav-link:hover { background-color: #333333; }
    /* Ocultar textos del sidebar, solo mostrar logo */
    .sideBarOriginal .navbar-nav { display: none !important; }
  </style>
</head>
<body>
  <!-- Sidebar solo con logo -->
  <div>
    <div id="miniSidebar" class="sideBarOriginal">
      <div class="brand-logo">
        <a class="d-none d-md-flex align-items-center gap-2" href="index.php?controller=Contrato&action=listar">
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-shield-fill-check" viewBox="0 0 16 16">
            <path fill-rule="evenodd" d="M8 0c-.69 0-1.843.265-2.928.56-1.11.3-2.229.655-2.887.87a1.54 1.54 0 0 0-1.044 1.262c-.596 4.477.787 7.795 2.465 9.99a11.8 11.8 0 0 0 2.517 2.453c.386.273.744.482 1.048.625.28.132.581.24.829.24s.548-.108.829-.24a7 7 0 0 0 1.048-.625 11.8 11.8 0 0 0 2.517-2.453c1.678-2.195 3.061-5.513 2.465-9.99a1.54 1.54 0 0 0-1.044-1.263 63 63 0 0 0-2.887-.87C9.843.266 8.69 0 8 0m2.146 5.146a.5.5 0 0 1 .708.708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 7.793z"/>
          </svg>
          <span class="fw-bold fs-4 site-logo-text">LegalContracts</span>
        </a>
      </div>
    </div>
  </div>

  <!-- Contenido centrado -->
  <div id="content" class="position-relative h-100">
    <div class="container my-5" style="max-width: 900px;">
      <div class="card shadow-sm">
        <div class="card-body p-4">

          <!-- Encabezado -->
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
              <h3 class="fw-bold mb-0">Editar Contrato</h3>
              <p class="text-muted mb-0">Modifique la información del contrato</p>
            </div>
            <a href="index.php?controller=Contrato&action=listar" class="btn btn-outline-secondary">
              <i class="bi bi-arrow-left"></i> Cancelar
            </a>
          </div>
          <hr>

          <form method="POST" action="index.php?controller=Contrato&action=actualizar" class="row g-3">
            <input type="hidden" name="id_contrato" value="<?= $contrato['id_contrato'] ?>">

            <!-- Título -->
            <div class="col-md-8">
              <label class="form-label fw-bold">Título del contrato <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="titulo"
                value="<?= htmlspecialchars($contrato['titulo_contrato']) ?>" required />
            </div>

            <!-- Proveedor -->
            <div class="col-md-4">
              <label class="form-label fw-bold">Proveedor de Nube <span class="text-danger">*</span></label>
              <select class="form-select" name="proveedor" id="proveedor" required>
                <option value="">Seleccione un proveedor</option>
                <option value="aws"   <?= $contrato['proveedor_contrato'] == 'aws'   ? 'selected' : '' ?>>AWS</option>
                <option value="azure" <?= $contrato['proveedor_contrato'] == 'azure' ? 'selected' : '' ?>>Azure</option>
                <option value="gcp"   <?= $contrato['proveedor_contrato'] == 'gcp'   ? 'selected' : '' ?>>Google Cloud</option>
              </select>
            </div>

            <!-- Descripción -->
            <div class="col-md-8">
              <label class="form-label fw-bold">Descripción / Contenido <span class="text-danger">*</span></label>
              <textarea class="form-control" name="descripcion" rows="6" required><?= htmlspecialchars($contrato['descripcion_contrato']) ?></textarea>
            </div>

            <!-- Info proveedor -->
            <div class="col-md-4">
              <label class="form-label fw-bold">Información del proveedor</label>
              <div class="card" style="background-color:#c2a5f8c2;">
                <div class="card-body">
                  <p class="mb-1">Región: <span id="region-info">-</span></p>
                  <p class="mb-1">Permite datos sensibles: <span id="sensibles-info">-</span></p>
                  <p class="mb-1">Ubicación: <span id="ubicacion-info">-</span></p>
                </div>
              </div>
            </div>

            <!-- Partes -->
            <div class="col-12">
              <h5 class="mt-2">Partes del contrato</h5>
              <table class="table table-bordered" id="tabla-partes">
                <thead class="table-light">
                  <tr><th>Usuario</th><th>Rol</th><th>Acciones</th></tr>
                </thead>
                <tbody>
                  <?php if (!empty($partes)): ?>
                    <?php foreach ($partes as $i => $parte): ?>
                      <tr>
                        <td><input type="text" class="form-control form-control-sm" name="usuarios[<?= $i ?>][nombre]" value="<?= htmlspecialchars($parte['nombre_parte']) ?>" required></td>
                        <td>
                          <select class="form-select form-select-sm" name="usuarios[<?= $i ?>][rol]" required>
                            <option value="Cliente"   <?= $parte['rol_parte'] == 'Cliente'   ? 'selected' : '' ?>>Cliente</option>
                            <option value="Proveedor" <?= $parte['rol_parte'] == 'Proveedor' ? 'selected' : '' ?>>Proveedor</option>
                          </select>
                        </td>
                        <td><button type="button" class="btn btn-sm btn-danger eliminar-fila"><i class="bi bi-trash"></i></button></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr>
                      <td><input type="text" class="form-control form-control-sm" name="usuarios[0][nombre]" placeholder="Nombre y correo" required></td>
                      <td>
                        <select class="form-select form-select-sm" name="usuarios[0][rol]" required>
                          <option value="Cliente">Cliente</option>
                          <option value="Proveedor">Proveedor</option>
                        </select>
                      </td>
                      <td><button type="button" class="btn btn-sm btn-danger eliminar-fila"><i class="bi bi-trash"></i></button></td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
              <button type="button" id="agregar-usuario" class="btn btn-light text-primary mb-3">
                <i class="bi bi-person-plus"></i> Agregar usuario
              </button>
            </div>

            <!-- Botones -->
            <div class="col-12 d-flex justify-content-end gap-2">
              <a href="index.php?controller=Contrato&action=listar" class="btn btn-outline-secondary">Cancelar</a>
              <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Guardar Cambios</button>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>

  <script>
    const proveedorData = {
      aws:   { region: "us-east-1",   sensibles: "Sí",  ubicacion: "Virginia, USA"   },
      azure: { region: "eastus",      sensibles: "No",  ubicacion: "Washington, USA" },
      gcp:   { region: "us-central1", sensibles: "Sí",  ubicacion: "Iowa, USA"       }
    };

    function actualizarInfoProveedor(val) {
      if (proveedorData[val]) {
        document.getElementById("region-info").textContent    = proveedorData[val].region;
        document.getElementById("sensibles-info").textContent = proveedorData[val].sensibles;
        document.getElementById("ubicacion-info").textContent = proveedorData[val].ubicacion;
      } else {
        document.getElementById("region-info").textContent    = "-";
        document.getElementById("sensibles-info").textContent = "-";
        document.getElementById("ubicacion-info").textContent = "-";
      }
    }

    const proveedorSelect = document.getElementById("proveedor");
    actualizarInfoProveedor(proveedorSelect.value);
    proveedorSelect.addEventListener("change", function() { actualizarInfoProveedor(this.value); });

    let contador = <?= count($partes) ?: 1 ?>;
    document.getElementById("agregar-usuario").addEventListener("click", function() {
      const tbody = document.querySelector("#tabla-partes tbody");
      const fila = document.createElement("tr");
      fila.innerHTML = `
        <td><input type="text" class="form-control form-control-sm" name="usuarios[${contador}][nombre]" placeholder="Nombre y correo" required></td>
        <td>
          <select class="form-select form-select-sm" name="usuarios[${contador}][rol]" required>
            <option value="Cliente">Cliente</option>
            <option value="Proveedor">Proveedor</option>
          </select>
        </td>
        <td><button type="button" class="btn btn-sm btn-danger eliminar-fila"><i class="bi bi-trash"></i></button></td>
      `;
      tbody.appendChild(fila);
      contador++;
    });

    document.getElementById("tabla-partes").addEventListener("click", function(e) {
      if (e.target.closest(".eliminar-fila")) e.target.closest("tr").remove();
    });
  </script>
</body>
</html>