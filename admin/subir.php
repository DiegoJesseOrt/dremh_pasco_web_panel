<?php
require_once 'auth_check.php';
require_once '../config/db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Recoger datos
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $fecha_publicacion = $_POST['fecha_publicacion'];
    $id_tipo_documento = intval($_POST['id_tipo_documento']);
    $id_area_competencia = intval($_POST['id_area_competencia']);
    // $id_usuario_logueado viene de auth_check.php

    // --- 2. LÓGICA DEL CONTADOR POR ÁREA ---
    // Buscamos cuál es el número más alto que tiene ESTA área actualmente
    $sql_conteo = "SELECT MAX(nro_publicacion_area) as maximo FROM publicaciones WHERE id_area_competencia = $id_area_competencia";
    $resultado_conteo = $conn->query($sql_conteo);
    $fila_conteo = $resultado_conteo->fetch_assoc();
    
    // Si el máximo es 5, el nuevo será 6. Si no hay nada (null), el nuevo será 1.
    $nuevo_correlativo = ($fila_conteo['maximo']) ? $fila_conteo['maximo'] + 1 : 1;

    // --- 3. PROCESAR ARCHIVO ---
    // ... (código anterior igual hasta la verificación de archivo) ...

    if (isset($_FILES["archivo"]) && $_FILES["archivo"]["error"] == 0) {
        
        $directorio_subida = "../uploads/";
        
        // 1. OBTENER EL NOMBRE ORIGINAL TAL CUAL
        $nombre_archivo = basename($_FILES["archivo"]["name"]);
        $ruta_completa_archivo = $directorio_subida . $nombre_archivo;

        // 2. EVITAR SOBREESCRIBIR (Si ya existe, agregar número)
        $contador = 1;
        while (file_exists($ruta_completa_archivo)) {
            // Separamos nombre y extensión
            $info = pathinfo($nombre_archivo);
            $nombre_sin_ext = $info['filename'];
            $ext = $info['extension'];
            
            // Generamos: "Nombre Original (1).pdf"
            $nuevo_nombre = $nombre_sin_ext . " (" . $contador . ")." . $ext;
            $ruta_completa_archivo = $directorio_subida . $nuevo_nombre;
            $contador++;
        }
        
        // Al salir del bucle, $ruta_completa_archivo tiene el nombre definitivo libre
        // Obtenemos solo el nombre final para la BD
        $nombre_final_db = basename($ruta_completa_archivo);

        // 3. MOVER EL ARCHIVO
        if (move_uploaded_file($_FILES["archivo"]["tmp_name"], $ruta_completa_archivo)) {
            
            // --- 4. INSERTAR EN BASE DE DATOS ---
            // Nota: Ya no necesitamos 'nombre_original' extra, porque el 'nombre_archivo' ES el original.
            
            $stmt = $conn->prepare("INSERT INTO publicaciones (
                                        titulo, 
                                        descripcion, 
                                        fecha_publicacion, 
                                        id_tipo_documento, 
                                        nombre_archivo, 
                                        id_usuario_que_subio, 
                                        id_area_competencia,
                                        nro_publicacion_area
                                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            
            $stmt->bind_param("sssisiii", 
                $titulo, 
                $descripcion, 
                $fecha_publicacion, 
                $id_tipo_documento, 
                $nombre_final_db, // Guardamos el nombre legible (ej: Informe 2025.pdf)
                $id_usuario_logueado,
                $id_area_competencia,
                $nuevo_correlativo
            );

            if ($stmt->execute()) {
                $stmt->close();
                $conn->close();
                header("Location: dashboard.php?status=success");
                exit;
            } else {
                echo "Error SQL: " . $stmt->error;
            }

        } else {
            echo "Error al mover archivo a la carpeta uploads.";
        }
    } else {
        echo "Error en la subida: " . $_FILES["archivo"]["error"];
    }
} else {
    header("Location: dashboard.php");
    exit;
}
?>