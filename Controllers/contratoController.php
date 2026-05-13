<?php
require_once "../Models/contratoModel.php";

class ContratoController
{

    public function guardar()
    {
        
        if (!isset($_SESSION['usuario_id'])) die("Error: No hay usuario en sesión");

        $titulo      = $_POST['titulo'];
        $proveedor   = $_POST['proveedor'];
        $descripcion = $_POST['descripcion'];
        $usuarios    = $_POST['usuarios'] ?? [];

        $contratoModel = new Contrato();
        $contratoId = $contratoModel->insertarContrato($titulo, $proveedor, $descripcion, $_SESSION['usuario_id']);
        if (!empty($usuarios)) $contratoModel->insertarPartes($contratoId, $usuarios);
        
        $contratoModel->registrarLog($_SESSION['usuario_id'], "Creación", "Contrato", $contratoId, "Contrato creado");
        header("Location: index.php?controller=Contrato&action=listar");
    }

     //PEQUEÑOA JUSTE///
    public function listar() {
   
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


    //samuel//
    // ← nuevo: agregar fecha de firma a cada contrato
    foreach ($contratos as $index => $contrato) {
    $contratos[$index]['fecha_firma'] = $contratoModel->obtenerFechaFirma($contrato['id_contrato']);
}

    

    include "../Views/src/contratos/contratos.php";
}

    public function editar()
    {
       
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
        $contratoModel->registrarLog($_SESSION['usuario_id'], "Edición", "Contrato", $id, "Contrato actualizado");

        // ✅ Mensaje de éxito en sesión
        $_SESSION['mensaje'] = "Contrato actualizado correctamente.";
        $_SESSION['tipo_mensaje'] = "success";

        header("Location: index.php?controller=Contrato&action=listar");
        exit();
    }
    public function firmar()
    {
      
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
        $contratoModel->registrarLog($_SESSION['usuario_id'], "Firma", "Contrato", $id, "Contrato firmado");

        $_SESSION['mensaje']      = "Contrato firmado correctamente.";
        $_SESSION['tipo_mensaje'] = "success";
        header("Location: index.php?controller=Contrato&action=listar");
        exit();
    }

    public function ver()
{
   
    if (!isset($_SESSION['usuario_id'])) die("Error: No hay usuario en sesión");

    $id            = (int)$_GET['id'];
    $contratoModel = new Contrato();
    $contrato      = $contratoModel->obtenerContrato($id);
    $partes        = $contratoModel->obtenerPartes($id);
    $fechaFirma    = $contratoModel->obtenerFechaFirma($id);
    $firma = $contratoModel->obtenerFirma($id);
    $contratoModel->registrarLog($_SESSION['usuario_id'], "Consulta", "Contrato", $id, "Contrato consultado");

    if (!$contrato) die("Contrato no encontrado");

    include "../Views/src/contratos/verContrato.php";
}

    public function validar() {

    if (!isset($_SESSION['usuario_id'])) die("Error: No hay usuario en sesión");

    $id            = (int)$_GET['id'];
    $contratoModel = new Contrato();
    $contratoModel->cambiarEstado($id, 'Validado');
    $contratoModel->registrarFechaValidacion($id); // ← nuevo
    $contratoModel->registrarLog($_SESSION['usuario_id'], "Validación", "Contrato", $id, "Contrato validado");

    $_SESSION['mensaje']      = "Contrato validado correctamente.";
    $_SESSION['tipo_mensaje'] = "success";
    header("Location: index.php?controller=Contrato&action=listar");
    exit();
}


///////////////SAMUEL//////////////
public function blockchain() {
    if (!isset($_SESSION['usuario_id'])) die("Error: No hay usuario en sesión");
    $contratoModel = new Contrato();
    // en vez de filtrar por contrato, traemos todas
     $pagina    = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $porPagina = 5;
    $offset    = ($pagina - 1) * $porPagina;
    $busqueda  = $_GET['search'] ?? null;
    $estado    = $_GET['estado'] ?? null;

    // Aquí pasamos el usuario en sesión
    $firmas = $contratoModel->obtenerFirmasPorUsuario($_SESSION['usuario_id']);
    $contratos = $contratoModel->listarContratosPorUsuarioPaginado(
        $_SESSION['usuario_id'], $porPagina, $offset, $busqueda, $estado
    );

    include "../Views/src/blockchain/blockchain.php";
}

public function registrarHash() {
 
    if (!isset($_SESSION['usuario_id'])) {
        die("Error: No hay usuario en sesión");
    }

    $contratoModel = new Contrato();
    $idContrato = $_POST['id_contrato'] ?? null;
    $contenidoContrato = $_POST['contenido'] ?? null;
    

    if (!$idContrato || !$contenidoContrato) {
        die("Error: Datos incompletos para generar hash");
    }

    $hash = $contratoModel->firmarContrato($idContrato, $_SESSION['usuario_id'], $contenidoContrato);
    echo "Hash generado y guardado: " . $hash;
}

public function auditoria() {
    if (!isset($_SESSION['usuario_id'])) {
        die("Error: No hay usuario en sesión");
    }

    $contratoModel = new Contrato();

    $busqueda = $_GET['search'] ?? null;
    $accion   = $_GET['accion'] ?? null;

    $logs = $contratoModel->obtenerLogsPorUsuario($_SESSION['usuario_id'], $busqueda, $accion);

    include "../Views/src/auditoria/auditorias.php";
}


}
