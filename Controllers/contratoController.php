<?php
require_once "../Models/contratoModel.php";

class ContratoController
{

    public function guardar()
    {
        session_start();
        if (!isset($_SESSION['usuario_id'])) die("Error: No hay usuario en sesión");

        $titulo      = $_POST['titulo'];
        $proveedor   = $_POST['proveedor'];
        $descripcion = $_POST['descripcion'];
        $usuarios    = $_POST['usuarios'] ?? [];

        $contratoModel = new Contrato();
        $contratoId = $contratoModel->insertarContrato($titulo, $proveedor, $descripcion, $_SESSION['usuario_id']);
        if (!empty($usuarios)) $contratoModel->insertarPartes($contratoId, $usuarios);

        header("Location: index.php?controller=Contrato&action=listar");
    }

    public function listar() {
    session_start();
    if (!isset($_SESSION['usuario_id'])) die("Error: No hay usuario en sesión");

    $contratoModel = new Contrato();
    $pagina    = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $porPagina = 5;
    $offset    = ($pagina - 1) * $porPagina;
    $busqueda  = $_GET['search'] ?? null;
    $estado    = $_GET['estado'] ?? null;

    $totalContratos = $contratoModel->contarContratosPorUsuario($_SESSION['usuario_id'], $busqueda, $estado);
    $contratos      = $contratoModel->listarContratosPorUsuarioPaginado($_SESSION['usuario_id'], $porPagina, $offset, $busqueda, $estado);
    $totalPaginas   = ($totalContratos > 0) ? ceil($totalContratos / $porPagina) : 1;

    // ← nuevo: agregar fecha de firma a cada contrato
    foreach ($contratos as &$contrato) {
        $contrato['fecha_firma'] = $contratoModel->obtenerFechaFirma($contrato['id_contrato']);
    }

    include "../Views/src/contratos/contratos.php";
}

    public function editar()
    {
        session_start();
        if (!isset($_SESSION['usuario_id'])) die("Error: No hay usuario en sesión");

        $id = (int)$_GET['id'];
        $contratoModel = new Contrato();
        $contrato = $contratoModel->obtenerContrato($id);
        $partes   = $contratoModel->obtenerPartes($id);

        if (!$contrato) die("Contrato no encontrado");

        include "../Views/src/contratos/editarContrato.php";
    }

    public function actualizar()
    {
        session_start();
        if (!isset($_SESSION['usuario_id'])) die("Error: No hay usuario en sesión");

        $id          = (int)$_POST['id_contrato'];
        $titulo      = $_POST['titulo'];
        $proveedor   = $_POST['proveedor'];
        $descripcion = $_POST['descripcion'];
        $usuarios    = $_POST['usuarios'] ?? [];

        $contratoModel = new Contrato();
        $contratoModel->actualizarContrato($id, $titulo, $proveedor, $descripcion);
        $contratoModel->eliminarPartes($id);
        if (!empty($usuarios)) $contratoModel->insertarPartes($id, $usuarios);

        // ✅ Mensaje de éxito en sesión
        $_SESSION['mensaje'] = "Contrato actualizado correctamente.";
        $_SESSION['tipo_mensaje'] = "success";

        header("Location: index.php?controller=Contrato&action=listar");
        exit();
    }
    public function firmar()
    {
        session_start();
        if (!isset($_SESSION['usuario_id'])) die("Error: No hay usuario en sesión");

        $id            = (int)$_GET['id'];
        $contratoModel = new Contrato();

        // Verificar que no haya firmado ya
        if ($contratoModel->yaFirmo($id, $_SESSION['usuario_id'])) {
            $_SESSION['mensaje']      = "Ya firmaste este contrato anteriormente.";
            $_SESSION['tipo_mensaje'] = "warning";
            header("Location: index.php?controller=Contrato&action=listar");
            exit();
        }

        // Mostrar modal de firma
        $contrato = $contratoModel->obtenerContrato($id);
        include "../Views/src/contratos/firmarContrato.php";
    }

    public function procesarFirma()
    {
        session_start();
        if (!isset($_SESSION['usuario_id'])) die("Error: No hay usuario en sesión");

        $id            = (int)$_POST['id_contrato'];
        $contratoModel = new Contrato();

        // Subir imagen
        if (!isset($_FILES['imagen_firma']) || $_FILES['imagen_firma']['error'] !== 0) {
            $_SESSION['mensaje']      = "Error: debes subir una imagen de firma.";
            $_SESSION['tipo_mensaje'] = "danger";
            header("Location: index.php?controller=Contrato&action=firmar&id=$id");
            exit();
        }

        $ext          = pathinfo($_FILES['imagen_firma']['name'], PATHINFO_EXTENSION);
        $permitidos   = ['jpg', 'jpeg', 'png'];
        if (!in_array(strtolower($ext), $permitidos)) {
            $_SESSION['mensaje']      = "Solo se permiten imágenes JPG o PNG.";
            $_SESSION['tipo_mensaje'] = "danger";
            header("Location: index.php?controller=Contrato&action=firmar&id=$id");
            exit();
        }

        $nombreArchivo = 'firma_' . $id . '_' . $_SESSION['usuario_id'] . '_' . time() . '.' . $ext;
        $carpeta = $_SERVER['DOCUMENT_ROOT'] . '/CONTEXTO/Views/src/assets/images/firmas/';

        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0755, true);
        }

        $destino = $carpeta . $nombreArchivo;

        $destino = $carpeta . $nombreArchivo;

        if (!move_uploaded_file($_FILES['imagen_firma']['tmp_name'], $destino)) {
            $_SESSION['mensaje']      = "Error al guardar la imagen.";
            $_SESSION['tipo_mensaje'] = "danger";
            header("Location: index.php?controller=Contrato&action=firmar&id=$id");
            exit();
        }

        $contratoModel->registrarFirma($id, $_SESSION['usuario_id'], $nombreArchivo);
        $contratoModel->cambiarEstado($id, 'Firmado');

        $_SESSION['mensaje']      = "Contrato firmado correctamente.";
        $_SESSION['tipo_mensaje'] = "success";
        header("Location: index.php?controller=Contrato&action=listar");
        exit();
    }

    public function ver()
{
    session_start();
    if (!isset($_SESSION['usuario_id'])) die("Error: No hay usuario en sesión");

    $id            = (int)$_GET['id'];
    $contratoModel = new Contrato();
    $contrato      = $contratoModel->obtenerContrato($id);
    $partes        = $contratoModel->obtenerPartes($id);
    $fechaFirma    = $contratoModel->obtenerFechaFirma($id);
    $firma = $contratoModel->obtenerFirma($id);

    if (!$contrato) die("Contrato no encontrado");

    include "../Views/src/contratos/verContrato.php";
}

    public function validar() {
    session_start();
    if (!isset($_SESSION['usuario_id'])) die("Error: No hay usuario en sesión");

    $id            = (int)$_GET['id'];
    $contratoModel = new Contrato();
    $contratoModel->cambiarEstado($id, 'Validado');
    $contratoModel->registrarFechaValidacion($id); // ← nuevo

    $_SESSION['mensaje']      = "Contrato validado correctamente.";
    $_SESSION['tipo_mensaje'] = "success";
    header("Location: index.php?controller=Contrato&action=listar");
    exit();
}
}
