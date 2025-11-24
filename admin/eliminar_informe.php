<?php
// 1. Verificador de Seguridad y Conexión
require_once 'auth_check.php';
require_once '../config/db_config.php';

// 2. Validar el ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}
$id_informe = intval($_GET['id']);
$es_super_admin = is_null($id_area_asignada_logueada);

// 3. Obtener el nombre del archivo ANTES de borrar (para eliminarlo del servidor)
$sql = "SELECT nombre_archivo, id_area_competencia FROM publicaciones WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_informe);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows == 1) {
    $fila = $resultado->fetch_assoc();
    $nombre_archivo = $fila['nombre_archivo'];
    $id_area_del_informe = $fila['id_area_competencia'];

    // 4. VERIFICACIÓN DE PERMISOS
    // ¿El usuario es Super-Admin O el informe pertenece a su área?
    if ($es_super_admin || $id_area_del_informe == $id_area_asignada_logueada) {
        
        // 5. Borrar el registro de la Base de Datos
        $stmt_delete = $conn->prepare("DELETE FROM publicaciones WHERE id = ?");
        $stmt_delete->bind_param("i", $id_informe);
        
        if ($stmt_delete->execute()) {
            
            // 6. Borrar el archivo físico del servidor
            $ruta_archivo = "../uploads/" . $nombre_archivo;
            if (file_exists($ruta_archivo)) {
                unlink($ruta_archivo);
            }
            $stmt_delete->close();
            $conn->close();
            header("Location: dashboard.php?status=deleted");
            exit;

        } else {
            echo "Error al eliminar de la base de datos.";
        }

    } else {
        // No tiene permisos
        $_SESSION['error_login'] = "Acceso denegado. No tienes permiso para eliminar este informe.";
        header("Location: logout.php"); // Forzar logout por seguridad
        exit;
    }
} else {
    echo "Informe no encontrado.";
}

$stmt->close();
$conn->close();
?>