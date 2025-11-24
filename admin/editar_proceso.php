<?php
// 1. Verificador de Seguridad y Conexión
require_once 'auth_check.php';
require_once '../config/db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 2. Obtener datos del formulario
    $id_informe = intval($_POST['id_informe']);
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $fecha_publicacion = $_POST['fecha_publicacion'];
    
    // CAMBIO: Recibir ID del tipo
    $id_tipo_documento = intval($_POST['id_tipo_documento']);
    
    $id_area_competencia = $_POST['id_area_competencia'];
    
    $id_area_asignada_logueada = $_SESSION['id_area_asignada']; 
    $es_super_admin = is_null($id_area_asignada_logueada);

    // 3. Obtener datos actuales (para permisos y archivo antiguo)
    $stmt_check = $conn->prepare("SELECT nombre_archivo, id_area_competencia FROM publicaciones WHERE id = ?");
    $stmt_check->bind_param("i", $id_informe);
    $stmt_check->execute();
    $resultado_check = $stmt_check->get_result();
    
    if ($resultado_check->num_rows != 1) { 
        echo "Error: Informe no existe."; exit; 
    }
    $informe_actual = $resultado_check->fetch_assoc();
    $stmt_check->close();

    // 4. VERIFICAR PERMISOS
    if (!$es_super_admin && $informe_actual['id_area_competencia'] != $id_area_asignada_logueada) {
        $_SESSION['error_login'] = "Acceso denegado.";
        header("Location: logout.php");
        exit;
    }

    // 5. Lógica de Reemplazo de Archivo
    // ... (código anterior) ...

    // 5. Lógica de Reemplazo de Archivo
    $nombre_archivo_sql = $informe_actual['nombre_archivo']; // Mantener actual por defecto
    
    if (isset($_FILES["archivo"]) && $_FILES["archivo"]["error"] == 0) {
        
        $directorio_subida = "../uploads/";
        
        // 1. Usar nombre original
        $nombre_archivo = basename($_FILES["archivo"]["name"]);
        $ruta_completa_archivo = $directorio_subida . $nombre_archivo;

        // 2. Evitar duplicados
        $contador = 1;
        while (file_exists($ruta_completa_archivo)) {
            $info = pathinfo($nombre_archivo);
            $nombre_sin_ext = $info['filename'];
            $ext = $info['extension'];
            $nuevo_nombre = $nombre_sin_ext . " (" . $contador . ")." . $ext;
            $ruta_completa_archivo = $directorio_subida . $nuevo_nombre;
            $contador++;
        }

        $nombre_final_db = basename($ruta_completa_archivo);

        // 3. Mover
        if (move_uploaded_file($_FILES["archivo"]["tmp_name"], $ruta_completa_archivo)) {
            $nombre_archivo_sql = $nombre_final_db;
            
            // Opcional: Borrar el archivo antiguo si el nombre es diferente
            $ruta_antigua = $directorio_subida . $informe_actual['nombre_archivo'];
            if (file_exists($ruta_antigua) && $nombre_archivo_sql != $informe_actual['nombre_archivo']) {
                unlink($ruta_antigua);
            }
        }
    }

    // ... (Resto del código UPDATE igual) ...

    // 6. Actualizar la Base de Datos
    // CAMBIO: Actualizamos 'id_tipo_documento' en vez de 'tipo_documento'
    $stmt_update = $conn->prepare("UPDATE publicaciones SET 
                                    titulo = ?, 
                                    descripcion = ?, 
                                    fecha_publicacion = ?, 
                                    id_tipo_documento = ?, 
                                    nombre_archivo = ?, 
                                    id_area_competencia = ? 
                                  WHERE id = ?");
    
    // Bind types: sssisii (string, string, string, INT, string, int, int)
    $stmt_update->bind_param("sssisii", 
        $titulo, 
        $descripcion, 
        $fecha_publicacion, 
        $id_tipo_documento, // El nuevo ID del tipo
        $nombre_archivo_sql,
        $id_area_competencia,
        $id_informe
    );

    if ($stmt_update->execute()) {
        $stmt_update->close();
        $conn->close();
        header("Location: dashboard.php?status=edited");
        exit;
    } else {
        echo "Error al actualizar la base de datos: " . $stmt_update->error;
    }

} else {
    header("Location: dashboard.php");
    exit;
}
?>