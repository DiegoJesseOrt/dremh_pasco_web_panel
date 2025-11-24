<?php
// 1. Verificador de Seguridad y Conexión
require_once 'auth_check.php';
require_once '../config/db_config.php';

// 2. Validar el ID (Global) que viene por URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}
$id_informe = intval($_GET['id']);
$id_area_asignada_logueada = $_SESSION['id_area_asignada'];
$es_super_admin = is_null($id_area_asignada_logueada);

// 3. Obtener los datos del informe
$sql = "SELECT * FROM publicaciones WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_informe);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows != 1) {
    echo "Informe no encontrado.";
    exit;
}
$informe = $resultado->fetch_assoc();

// 4. VERIFICAR PERMISOS
if (!$es_super_admin && $informe['id_area_competencia'] != $id_area_asignada_logueada) {
    $_SESSION['error_login'] = "Acceso denegado. No tienes permiso para editar este informe.";
    header("Location: logout.php");
    exit;
}

// 5. OBTENER DATOS AUXILIARES
if ($es_super_admin) {
    $query_areas = "SELECT * FROM areas ORDER BY id ASC";
    $resultado_areas = $conn->query($query_areas);
}

$query_tipos = "SELECT * FROM tipos_documento ORDER BY id ASC";
$res_tipos = $conn->query($query_tipos);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Informe - DREMH Pasco</title>
    <link rel="icon" href="../assets/img/dremhlogoicon.png" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- ESTILOS GENERALES --- */
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Poppins', sans-serif; background-color: #f4f6f9; height: 100vh; overflow: hidden; }
        
        .dashboard-wrapper { display: flex; height: 100%; position: relative; }
        
        /* --- SIDEBAR --- */
        .sidebar {
            width: 260px; background-color: #2c3136; color: #fff;
            display: flex; flex-direction: column; padding: 20px; flex-shrink: 0;
            transition: all 0.3s ease; z-index: 1000; overflow-y: auto;
        }
        .brand { text-align: center; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 2.5px solid #4b545c; }
        .brand h3 { font-size: 18px; margin: 10px 0 0 0; font-weight: 600; }

        .user-panel { display: flex; align-items: center; margin-bottom: 20px; }
        .user-avatar { width: 40px; height: 40px; background: #f39c12; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; margin-right: 10px; }
        .user-info span { display: block; font-size: 14px; }
        .user-info small { font-size: 11px; color: #b8c7ce; }

        .btn-back { background: #4b545c; color: white; text-decoration: none; padding: 10px; border-radius: 4px; display: flex; align-items: center; margin-bottom: 10px; transition: 0.3s; }
        .btn-back:hover { background: #606a72; }
        .btn-back i { margin-right: 10px; }

        /* --- MAIN CONTENT --- */
        .main-content { flex: 1; padding: 20px 40px; overflow-y: auto; width: 100%; transition: 0.3s; }
        
        .content-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .page-title h1 { font-size: 24px; margin: 0; color: #333; }
        .page-title span { font-size: 14px; color: #777; }

        /* --- FORMULARIO CARD --- */
        .card { background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 30px; max-width: 800px; margin: 0 auto; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; color: #333; font-size: 14px; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-family: 'Poppins', sans-serif; font-size: 14px; }
        .full-width { grid-column: span 2; }

        .current-file-info { background: #f8f9fa; border: 1px dashed #ccc; padding: 10px; border-radius: 4px; font-size: 13px; margin-bottom: 10px; display: flex; align-items: center; flex-wrap: wrap; gap: 5px; }
        .current-file-info i { color: #dd4b39; margin-right: 5px; font-size: 16px; }
        .current-file-info a { word-break: break-all; }

        .form-actions { margin-top: 20px; text-align: right; border-top: 1px solid #eee; padding-top: 20px; }
        .btn-cancel { padding: 10px 20px; background: #e0e0e0; color: #333; text-decoration: none; border-radius: 4px; margin-right: 10px; font-weight: 500; display: inline-block; }
        .btn-save { padding: 10px 25px; background: #f39c12; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: 600; font-size: 15px; font-family: 'Poppins', sans-serif; }
        .btn-save:hover { background: #e08e0b; }

        /* --- RESPONSIVE MOBILE --- */
        .mobile-header { display: none; }
        .overlay { display: none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:900; }

        @media (max-width: 768px) {
            /* Sidebar Móvil */
            .sidebar { position: fixed; top: 0; left: -260px; height: 100%; box-shadow: 2px 0 10px rgba(0,0,0,0.2); }
            .sidebar.active { left: 0; }
            
            /* Header Móvil */
            .mobile-header { 
                display: flex; align-items: center; justify-content: space-between;
                background: #2c3136; color: white; padding: 10px 20px; margin-bottom: 15px; border-radius: 8px;
            }
            .menu-toggle { font-size: 24px; cursor: pointer; background: none; border: none; color: white; }

            .main-content { padding: 15px; }
            .page-title h1 { font-size: 20px; }
            
            /* Ajuste de Formulario (1 Columna) */
            .form-grid { grid-template-columns: 1fr; }
            .full-width { grid-column: span 1; }
            .card { padding: 20px; }
            
            /* Botones ancho completo */
            .btn-cancel, .btn-save { width: 100%; margin-bottom: 10px; text-align: center; margin-right: 0; }
            
            .overlay.active { display: block; }
        }
    </style>
</head>
<body>

<div class="overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<div class="dashboard-wrapper">

    <aside class="sidebar" id="mySidebar">
        <div class="brand">
            <img src="../assets/img/dremhlogo.png" alt="Logo" style="background:white; border-radius:50%; padding: 2px; width: 80px;"> 
            <h3>DREMH Panel</h3>
        </div>

        <div class="user-panel">
            <div class="user-avatar"><i class="fa-solid fa-pen"></i></div>
            <div class="user-info">
                <span>Modo Edición</span>
                <small>
                    <?php 
                    if ($es_super_admin) {
                        echo "Expediente Total Nº: " . $informe['id'];
                    } else {
                        echo "Nº Expediente: " . $informe['nro_publicacion_area'];
                    }
                    ?>
                </small>
            </div>
        </div>

        <a href="dashboard.php" class="btn-back">
            <i class="fa-solid fa-arrow-left"></i> Volver al Dashboard
        </a>
        
        <div style="margin-top: auto; font-size: 12px; color: #777; text-align: center; padding-top: 20px;">
            DREMH Pasco &copy; <?php echo date('Y'); ?>
        </div>
    </aside>

    <main class="main-content">
        
        <div class="mobile-header">
            <span>EDITAR PUBLICACIÓN</span>
            <button class="menu-toggle" onclick="toggleSidebar()">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>

        <div class="content-header">
            <div class="page-title">
                <h1>Editar Publicación</h1>
                <span>Actualiza los detalles o reemplaza el archivo</span>
            </div>
        </div>

        <div class="card">
            <form action="editar_proceso.php" method="POST" enctype="multipart/form-data">
                
                <input type="hidden" name="id_informe" value="<?php echo $informe['id']; ?>">

                <div class="form-grid">
                    <div class="form-group full-width">
                        <label>Título del Documento:</label>
                        <input type="text" name="titulo" value="<?php echo htmlspecialchars($informe['titulo']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Fecha de Publicación:</label>
                        <input type="date" name="fecha_publicacion" value="<?php echo $informe['fecha_publicacion']; ?>" required>
                    </div>

                    <?php if ($es_super_admin): ?>
                    <div class="form-group">
                        <label>Área de Competencia:</label>
                        <select name="id_area_competencia" required>
                            <?php 
                            if ($resultado_areas) {
                                while($area = $resultado_areas->fetch_assoc()) {
                                    $selected = ($area['id'] == $informe['id_area_competencia']) ? 'selected' : '';
                                    echo '<option value="' . $area['id'] . '" ' . $selected . '>' . htmlspecialchars($area['nombre_area']) . '</option>';
                                } 
                            }
                            ?>
                        </select>
                    </div>
                    <?php else: ?>
                        <input type="hidden" name="id_area_competencia" value="<?php echo $id_area_asignada_logueada; ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label>Tipo de Documento:</label>
                        <select name="id_tipo_documento" required>
                            <option value="">-- Seleccione Tipo --</option>
                            <?php 
                            if ($res_tipos->num_rows > 0) {
                                while($tipo = $res_tipos->fetch_assoc()) {
                                    $selected = ($tipo['id'] == $informe['id_tipo_documento']) ? 'selected' : '';
                                    echo '<option value="' . $tipo['id'] . '" ' . $selected . '>' . htmlspecialchars($tipo['nombre_tipo']) . '</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label>Descripción:</label>
                        <textarea name="descripcion" rows="4"><?php echo htmlspecialchars($informe['descripcion']); ?></textarea>
                    </div>

                    <div class="form-group full-width">
                        <label>Archivo Actual:</label>
                        <div class="current-file-info">
                            <i class="fa-regular fa-file-pdf"></i>
                            <a href="../uploads/<?php echo htmlspecialchars($informe['nombre_archivo']); ?>" target="_blank" style="color: #0056b3; text-decoration:none;">
                                <?php echo htmlspecialchars($informe['nombre_archivo']); ?>
                            </a>
                        </div>

                        <label style="margin-top: 15px;">Reemplazar Archivo (Opcional):</label>
                        <input type="file" name="archivo" accept=".pdf,.doc,.docx,.xls,.xlsx">
                        <small style="color: #777;">Deja esto vacío si no quieres cambiar el archivo actual.</small>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="dashboard.php" class="btn-cancel">Cancelar</a>
                    <button type="submit" class="btn-save">
                        <i class="fa-solid fa-floppy-disk" style="margin-right: 5px;"></i> GUARDAR CAMBIOS
                    </button>
                </div>

            </form>
        </div>

    </main>
</div>

<script>
    function toggleSidebar() {
        var sidebar = document.getElementById('mySidebar');
        var overlay = document.getElementById('sidebarOverlay');
        
        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
    }
</script>

</body>
</html>
<?php $conn->close(); ?>