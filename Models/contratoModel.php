<?php
require_once "conexionBD.php";

class Contrato
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->conectar();
    }

    // Insertar contrato y devolver el ID
    public function insertarContrato($titulo, $proveedor, $descripcion, $idUsuario)
    {
        $sql = "INSERT INTO contratos 
                (titulo_contrato, proveedor_contrato, descripcion_contrato, id_usuario, estado_contrato, fecha_contrato) 
                VALUES (:titulo, :proveedor, :descripcion, :idUsuario, :estado, :fecha)";
        $stmt = $this->conn->prepare($sql);
        $estado = "Borrador";
        $fecha = date("Y-m-d");
        $stmt->bindParam(":titulo", $titulo);
        $stmt->bindParam(":proveedor", $proveedor);
        $stmt->bindParam(":descripcion", $descripcion);
        $stmt->bindParam(":idUsuario", $idUsuario, PDO::PARAM_INT);
        $stmt->bindParam(":estado", $estado);
        $stmt->bindParam(":fecha", $fecha);
        $stmt->execute();
        return $this->conn->lastInsertId();
    }

    // Obtener un contrato por ID
    public function obtenerContrato($idContrato)
    {
        $sql = "SELECT * FROM contratos WHERE id_contrato = :idContrato";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":idContrato", $idContrato, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Obtener partes de un contrato
    public function obtenerPartes($idContrato)
    {
        $sql = "SELECT * FROM partes_contratos WHERE id_contrato = :idContrato";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":idContrato", $idContrato, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Actualizar contrato
    public function actualizarContrato($idContrato, $titulo, $proveedor, $descripcion)
    {
        $sql = "UPDATE contratos 
                SET titulo_contrato = :titulo, proveedor_contrato = :proveedor, descripcion_contrato = :descripcion 
                WHERE id_contrato = :idContrato";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":titulo", $titulo);
        $stmt->bindParam(":proveedor", $proveedor);
        $stmt->bindParam(":descripcion", $descripcion);
        $stmt->bindParam(":idContrato", $idContrato, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Eliminar partes de un contrato (para reinsertarlas al editar)
    public function eliminarPartes($idContrato)
    {
        $sql = "DELETE FROM partes_contratos WHERE id_contrato = :idContrato";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":idContrato", $idContrato, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Insertar partes del contrato
    public function insertarPartes($contratoId, $usuarios)
    {
        $sql = "INSERT INTO partes_contratos (id_contrato, nombre_parte, rol_parte) 
                VALUES (:idContrato, :nombre, :rol)";
        $stmt = $this->conn->prepare($sql);
        foreach ($usuarios as $usuario) {
            $stmt->bindParam(":idContrato", $contratoId, PDO::PARAM_INT);
            $stmt->bindParam(":nombre", $usuario['nombre']);
            $stmt->bindParam(":rol", $usuario['rol']);
            $stmt->execute();
        }
    }

    // Cambiar estado del contrato
    public function cambiarEstado($idContrato, $estado)
    {
        $sql = "UPDATE contratos SET estado_contrato = :estado WHERE id_contrato = :idContrato";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":estado", $estado);
        $stmt->bindParam(":idContrato", $idContrato, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Registrar firma
    public function registrarFirma($idContrato, $idUsuario, $imagenFirma)
    {
        $hashFirma = hash('sha256', $idContrato . $idUsuario . date('Y-m-d H:i:s') . uniqid());
        $sql = "INSERT INTO firmas_contratos (id_contrato, id_usuario, hash_firma, imagen_firma) 
            VALUES (:idContrato, :idUsuario, :hashFirma, :imagenFirma)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":idContrato", $idContrato, PDO::PARAM_INT);
        $stmt->bindParam(":idUsuario", $idUsuario, PDO::PARAM_INT);
        $stmt->bindParam(":hashFirma", $hashFirma);
        $stmt->bindParam(":imagenFirma", $imagenFirma);
        return $stmt->execute();
    }

    public function yaFirmo($idContrato, $idUsuario)
    {
        $sql = "SELECT COUNT(*) as total FROM firmas_contratos 
            WHERE id_contrato = :idContrato AND id_usuario = :idUsuario";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":idContrato", $idContrato, PDO::PARAM_INT);
        $stmt->bindParam(":idUsuario", $idUsuario, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'] > 0;
    }

    // Listar contratos paginados
    public function listarContratosPorUsuarioPaginado($idUsuario, $limit, $offset, $busqueda = null, $estado = null)
    {
        $sql = "SELECT id_contrato, titulo_contrato, estado_contrato, fecha_contrato, fecha_validacion 
        FROM contratos 
        WHERE id_usuario = :idUsuario";
        if (!empty($busqueda)) $sql .= " AND titulo_contrato LIKE :busqueda";
        if (!empty($estado))   $sql .= " AND estado_contrato = :estado";
        $sql .= " ORDER BY fecha_contrato DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":idUsuario", $idUsuario, PDO::PARAM_INT);
        if (!empty($busqueda)) {
            $like = "%$busqueda%";
            $stmt->bindParam(":busqueda", $like);
        }
        if (!empty($estado))   $stmt->bindParam(":estado", $estado);
        $stmt->bindParam(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindParam(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

//samuel//

    // Obtener todas las firmas de los contratos de un usuario
public function obtenerFirmasPorUsuario($idUsuario) {
    $sql = "SELECT f.id_firma, f.hash_firma, f.fecha_firma, f.id_contrato
            FROM firmas_contratos f
            INNER JOIN contratos c ON f.id_contrato = c.id_contrato
            WHERE c.id_usuario = :idUsuario
            ORDER BY f.fecha_firma DESC";
    $stmt = $this->conn->prepare($sql);
    $stmt->bindParam(":idUsuario", $idUsuario, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function obtenerLogsPorUsuario($idUsuario, $busqueda = null, $accion = null) {
    $sql = "SELECT 
                l.created_at,
                l.accion,
                l.entidad_id,
                l.detalles,
                l.ip_origen,
                u.nombre_usuario
            FROM logs l
            LEFT JOIN usuarios u ON l.id_usuario = u.id_usuario
            WHERE l.id_usuario = :idUsuario";

    if (!empty($busqueda)) {
        $sql .= " AND (l.accion LIKE :busqueda OR l.detalles LIKE :busqueda)";
    }
    if (!empty($accion)) {
        $sql .= " AND l.accion = :accion";
    }

    $sql .= " ORDER BY l.created_at DESC";

    $stmt = $this->conn->prepare($sql);
    $stmt->bindParam(":idUsuario", $idUsuario, PDO::PARAM_INT);

    if (!empty($busqueda)) {
        $like = "%$busqueda%";
        $stmt->bindParam(":busqueda", $like);
    }
    if (!empty($accion)) {
        $stmt->bindParam(":accion", $accion);
    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


// samuel //

    // Contar contratos
    public function contarContratosPorUsuario($idUsuario, $busqueda = null, $estado = null)
    {
        $sql = "SELECT COUNT(*) as total FROM contratos WHERE id_usuario = :idUsuario";
        if (!empty($busqueda)) $sql .= " AND titulo_contrato LIKE :busqueda";
        if (!empty($estado))   $sql .= " AND estado_contrato = :estado";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":idUsuario", $idUsuario, PDO::PARAM_INT);
        if (!empty($busqueda)) {
            $like = "%$busqueda%";
            $stmt->bindParam(":busqueda", $like);
        }
        if (!empty($estado))   $stmt->bindParam(":estado", $estado);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    public function registrarFechaValidacion($idContrato)
    {
        $sql  = "UPDATE contratos SET fecha_validacion = NOW() WHERE id_contrato = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":id", $idContrato, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function obtenerFechaFirma($idContrato)
    {
        $sql  = "SELECT fecha_firma FROM firmas_contratos WHERE id_contrato = :id ORDER BY fecha_firma DESC LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":id", $idContrato, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $row['fecha_firma'] : null;
    }

    public function obtenerFirma($idContrato)
    {
        $sql  = "SELECT f.*, u.nombre_usuario 
             FROM firmas_contratos f
             JOIN usuarios u ON f.id_usuario = u.id_usuario
             WHERE f.id_contrato = :id 
             ORDER BY f.fecha_firma DESC LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":id", $idContrato, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    ////////////SAMUEL//////////////

    public function firmarContrato($idContrato, $idUsuario, $contenidoContrato) {
    // Generar hash SHA256
    $hashFirma = hash('sha256', $contenidoContrato . $idUsuario . time());

    // Insertar registro en firmas_contratos
    $sql = "INSERT INTO firmas_contratos (id_contrato, id_usuario, hash_firma, imagen_firma, fecha_firma) 
        VALUES (:idContrato, :idUsuario, :hashFirma, '', NOW())";
    $stmt = $this->conn->prepare($sql);
    $stmt->bindParam(":idContrato", $idContrato, PDO::PARAM_INT);
    $stmt->bindParam(":idUsuario", $idUsuario, PDO::PARAM_INT);
    $stmt->bindParam(":hashFirma", $hashFirma);
    $stmt->execute();

    // Actualizar estado del contrato
    $sqlUpdate = "UPDATE contratos SET estado_contrato = 'Firmado' WHERE id_contrato = :idContrato";
    $stmtUpdate = $this->conn->prepare($sqlUpdate);
    $stmtUpdate->bindParam(":idContrato", $idContrato, PDO::PARAM_INT);
    $stmtUpdate->execute();

    return $hashFirma;
}

public function obtenerTodasLasFirmas() {
    $sql = "SELECT * FROM firmas_contratos ORDER BY fecha_firma DESC";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function registrarLog($idUsuario, $accion, $entidad, $entidadId, $detalles) {
    $sql = "INSERT INTO logs (id_usuario, accion, entidad, entidad_id, detalles, ip_origen, created_at)
            VALUES (:idUsuario, :accion, :entidad, :entidadId, :detalles, :ip_origen, NOW())";
    $stmt = $this->conn->prepare($sql);
    $stmt->bindParam(":idUsuario", $idUsuario, PDO::PARAM_INT);
    $stmt->bindParam(":accion", $accion);
    $stmt->bindParam(":entidad", $entidad);
    $stmt->bindParam(":entidadId", $entidadId, PDO::PARAM_INT);
    $stmt->bindParam(":detalles", $detalles);
    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    $stmt->bindParam(":ip_origen", $ip);
    $stmt->execute();
}

public function obtenerLogs($search = null, $accion = null) {
    $sql = "SELECT l.*, u.nombre_usuario 
            FROM logs l
            LEFT JOIN usuarios u ON l.id_usuario = u.id_usuario";
    
    $conditions = [];
    $params = [];

    // Filtro por texto (buscar en varias columnas)
    if ($search) {
        $conditions[] = "(l.accion LIKE :search 
                         OR l.entidad LIKE :search 
                         OR u.nombre_usuario LIKE :search 
                         OR l.detalles LIKE :search)";
        $params[':search'] = "%$search%";
    }

    // Filtro por tipo de acción específico
    if ($accion) {
        $conditions[] = "l.accion = :accion";
        $params[':accion'] = $accion;
    }

    // Si hay condiciones, las añadimos al SQL
    if (!empty($conditions)) {
        $sql .= " WHERE " . implode(" AND ", $conditions);
    }

    $sql .= " ORDER BY l.created_at DESC";

    $stmt = $this->conn->prepare($sql);

    // Bind de parámetros
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}