<?php 
require_once 'auth_check.php';
require_once '../config/db_config.php';

$id_area_asignada_logueada = $_SESSION['id_area_asignada']; 
$es_super_admin = is_null($id_area_asignada_logueada);

// --- 1. OBTENCIÓN DE DATOS AUXILIARES ---

// Obtener Tipos de Documento
$query_tipos = "SELECT * FROM tipos_documento ORDER BY id ASC";
$res_tipos = $conn->query($query_tipos);
$lista_tipos = [];
if ($res_tipos->num_rows > 0) {
    while($row = $res_tipos->fetch_assoc()) { $lista_tipos[] = $row; }
}

// Obtener Áreas (Solo si es Super Admin, para llenar el filtro)
$lista_areas = [];
if ($es_super_admin) {
    $query_areas = "SELECT * FROM areas ORDER BY id ASC";
    $resultado_areas = $conn->query($query_areas);
    if ($resultado_areas->num_rows > 0) {
        while($row = $resultado_areas->fetch_assoc()) { $lista_areas[] = $row; }
    }
}

// --- 2. CONSTRUCCIÓN DE FILTROS ---
$where_clauses = [];

// A) Filtro de Área
if (!$es_super_admin) {
    // Si NO es super admin, forzamos su propia área
    $where_clauses[] = "P.id_area_competencia = " . intval($id_area_asignada_logueada);
} else {
    // Si ES super admin, verificamos si seleccionó un área específica en el filtro
    if (isset($_GET['filtro_area']) && !empty($_GET['filtro_area'])) {
        $id_area_filtro = intval($_GET['filtro_area']);
        $where_clauses[] = "P.id_area_competencia = $id_area_filtro";
    }
}

// B) Búsqueda por texto
$termino_busqueda = "";
if (isset($_GET['buscar']) && !empty($_GET['buscar'])) {
    $termino_busqueda = $conn->real_escape_string($_GET['buscar']);
    $where_clauses[] = "(P.titulo LIKE '%$termino_busqueda%' OR P.descripcion LIKE '%$termino_busqueda%')";
}

// C) Filtro por Tipo
$filtro_tipo = "";
if (isset($_GET['filtro_tipo']) && !empty($_GET['filtro_tipo'])) {
    $filtro_tipo = intval($_GET['filtro_tipo']);
    $where_clauses[] = "P.id_tipo_documento = $filtro_tipo";
}

// D) Ordenamiento
$orden = "DESC"; 
if (isset($_GET['orden']) && $_GET['orden'] == 'ASC') { $orden = "ASC"; }

// --- 3. CONSULTA PRINCIPAL ---
$sql_gestion = "SELECT P.id, P.nro_publicacion_area, P.titulo, P.fecha_publicacion, P.nombre_archivo, 
                       A.nombre_area, T.nombre_tipo
                FROM publicaciones P 
                JOIN areas A ON P.id_area_competencia = A.id
                LEFT JOIN tipos_documento T ON P.id_tipo_documento = T.id";

if (count($where_clauses) > 0) {
    $sql_gestion .= " WHERE " . implode(" AND ", $where_clauses);
}

$sql_gestion .= " ORDER BY P.id $orden"; 
$resultado_gestion = $conn->query($sql_gestion);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Dashboard - DREMH Pasco</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="../assets/img/dremhlogoicon.png" type="image/png">
    <style>
        /* --- ESTILOS GENERALES --- */
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Poppins', sans-serif; background-color: #f4f6f9; height: 100vh; overflow: hidden; }
        
        .dashboard-wrapper { display: flex; height: 100%; position: relative; }
        
        /* --- SIDEBAR (Barra Lateral) --- */
        .sidebar { 
            width: 280px; /* Un poco más ancho para el perfil */
            background-color: #2c3136; 
            color: #fff; 
            display: flex; flex-direction: column; padding: 20px; 
            flex-shrink: 0; overflow-y: auto; transition: all 0.3s ease;
            z-index: 1000;
        }

        /* ESTILOS DEL NUEVO PERFIL LATERAL */
        .sidebar-profile-container {
            text-align: center;
            padding: 20px 0 30px 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }

        .panel-type-title {
            font-size: 16px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 25px;
            display: block;
            text-transform: capitalize;
            letter-spacing: 0.5px;
        }

        .avatar-large {
            width: 110px;
            height: 110px;
            margin: 0 auto 15px auto;
            border: 4px solid #4b545c; /* Borde del círculo */
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #3a4047; /* Fondo del círculo */
        }

        .avatar-large i {
            font-size: 55px;
            color: #ffffff;
        }

        .profile-name {
            font-size: 19px;
            font-weight: 700;
            color: #ffffff;
            margin: 10px 0 5px 0;
            display: block;
        }

        .profile-role {
            font-size: 13px;
            color: #b8c7ce; /* Color gris claro */
            font-weight: 400;
            margin-top: 0;
        }

        .nav-link-logout { margin-top: auto; color: #ff6b6b; text-decoration: none; display: flex; align-items: center; padding: 10px; transition: 0.3s; font-size: 14px; }
        .nav-link-logout:hover { background: rgba(255,255,255,0.1); border-radius: 4px; }

        /* --- MAIN CONTENT --- */
        .main-content { flex: 1; padding: 20px 40px; overflow-y: auto; width: 100%; transition: 0.3s; }
        .content-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px; }
        .page-title h1 { font-size: 24px; margin: 0; color: #333; }
        .page-title span { font-size: 14px; color: #777; }
        
        .btn-add-new { background-color: #0056b3; color: white; padding: 10px 20px; border-radius: 30px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; border: none; cursor: pointer; box-shadow: 0 4px 6px rgba(0,86,179,0.3); transition: 0.3s; font-family: 'Poppins', sans-serif; font-size: 14px; }
        .btn-add-new:hover { background-color: #004494; transform: translateY(-2px); }

        /* BARRA DE FILTROS SUPERIOR */
        .filter-bar { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 25px; }
        .filter-form { display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap; }
        .filter-item { flex: 1; min-width: 150px; }
        .filter-item label { font-size: 13px; font-weight: 500; color: #555; display: block; margin-bottom: 5px; }
        .filter-control { width: 100%; padding: 8px 10px; border: 1px solid #ddd; border-radius: 4px; font-family: 'Poppins', sans-serif; font-size: 14px; color: #333; }
        
        .btn-apply-filter { background: #f39c12; color: white; border: none; padding: 9px 20px; border-radius: 4px; cursor: pointer; font-weight: 600; height: 38px; display: inline-flex; align-items: center; gap: 5px; font-family: 'Poppins', sans-serif; }
        .btn-apply-filter:hover { background: #e08e0b; }
        
        .btn-clear-filter { background: #e0e0e0; color: #333; text-decoration: none; padding: 9px 15px; border-radius: 4px; font-weight: 600; height: 38px; display: inline-flex; align-items: center; font-size: 13px; }
        .btn-clear-filter:hover { background: #dcdcdc; }

        /* FORM SUBIDA */
        #form-upload-container { display: none; background: white; padding: 25px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border-left: 5px solid #0056b3; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 500; color: #333; font-size: 14px; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-family: 'Poppins', sans-serif; font-size: 14px; }
        .full-width { grid-column: span 2; }

        /* TABLE */
        .card { background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow: hidden; margin-bottom: 20px; }
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 600px; }
        thead { background-color: #2c3136; color: white; }
        th { text-align: left; padding: 15px; font-weight: 500; font-size: 14px; letter-spacing: 0.5px; }
        tbody tr { border-bottom: 1px solid #eee; transition: background 0.2s; }
        tbody tr:hover { background-color: #f9f9f9; }
        td { padding: 15px; font-size: 14px; color: #555; vertical-align: middle; }

        .action-btn { display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 4px; color: white; margin-right: 5px; text-decoration: none; transition: 0.2s; }
        .btn-view { background-color: #3c8dbc; }
        .btn-edit { background-color: #f39c12; }
        .btn-delete { background-color: #dd4b39; }
        .action-btn:hover { opacity: 0.8; }
        .badge-tipo { background: #e8e8e8; color: #555; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        
        .badge-area { padding: 4px 10px; border-radius: 12px; color: white; font-size: 10px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; }
        .area-mineria { background-color: #f97316; }
        .area-hidro { background-color: #2563eb; }
        .area-amb { background-color: #16a34a; }
        .area-elec { background-color: #ca8a04; }
        .area-fisc { background-color: #dc2626; }
        .area-def { background-color: #6c757d; }

        .alert { padding: 15px; margin-bottom: 20px; border-radius: 4px; font-size: 14px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        /* --- RESPONSIVE MOBILE --- */
        .mobile-header { display: none; }
        .overlay { display: none; position: fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:900; }

        @media (max-width: 768px) {
            .sidebar { position: fixed; top: 0; left: -280px; height: 100%; box-shadow: 2px 0 10px rgba(0,0,0,0.2); }
            .sidebar.active { left: 0; }
            
            .mobile-header { 
                display: flex; align-items: center; justify-content: space-between;
                background: #2c3136; color: white; padding: 10px 20px; margin-bottom: 15px; border-radius: 8px;
            }
            .menu-toggle { font-size: 24px; cursor: pointer; background: none; border: none; color: white; }

            .main-content { padding: 15px; }
            .page-title h1 { font-size: 20px; }
            .page-title span { display: none; }
            
            .form-grid { grid-template-columns: 1fr; }
            .full-width { grid-column: span 1; }
            .btn-add-new { width: 100%; justify-content: center; margin-top: 10px; }
            
            .filter-form { flex-direction: column; align-items: stretch; }
            .filter-item { width: 100%; }
            .btn-apply-filter, .btn-clear-filter { width: 100%; justify-content: center; margin-top: 5px; }

            .overlay.active { display: block; }
        }
    </style>
</head>
<body>

<div class="overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<div class="dashboard-wrapper">

    <aside class="sidebar" id="mySidebar">
        
        <?php
        // --- LÓGICA PARA EL DISEÑO DEL PERFIL ---
        
        if ($es_super_admin) {
            $titulo_panel = "Panel de Administrador";
            // Icono para admin (corbata)
            $icono_avatar = "fa-user-tie"; 
        } else {
            // Título dinámico según el rol (Ej: Panel de Jefe de Minería)
            // Si el rol es muy largo, podrías recortarlo aquí
            $titulo_panel = "Panel de " . $rol_usuario_logueado;
            
            // Icono para usuario normal (silueta)
            $icono_avatar = "fa-user"; 
        }
        ?>

        <div class="sidebar-profile-container">
            
            <span class="panel-type-title"><?php echo htmlspecialchars($titulo_panel); ?></span>

            <div class="avatar-large">
                <i class="fa-solid <?php echo $icono_avatar; ?>"></i>
            </div>

            <div class="profile-name">
                <?php echo htmlspecialchars($nombre_persona_logueada); ?>
            </div>

            <div class="profile-role">
                <?php echo htmlspecialchars($rol_usuario_logueado); ?>
            </div>

        </div>
        <a href="logout.php" class="nav-link-logout">
            <i class="fa-solid fa-right-from-bracket" style="margin-right: 10px;"></i> Cerrar Sesión
        </a>
    </aside>

    <main class="main-content">
        
        <div class="mobile-header">
            <span>DREMH PANEL</span>
            <button class="menu-toggle" onclick="toggleSidebar()">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
        
        <div class="content-header">
            <div class="page-title">
                <h1>Gestión de Publicaciones</h1>
                <span>Administra los informes y archivos del sistema</span>
            </div>
            
            <button class="btn-add-new" onclick="toggleForm()">
                <i class="fa-solid fa-plus"></i> NUEVA PUBLICACIÓN
            </button>
        </div>

        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] == 'success') echo "<div class='alert alert-success'>¡Operación realizada con éxito!</div>"; ?>
            <?php if ($_GET['status'] == 'deleted') echo "<div class='alert alert-danger'>El registro ha sido eliminado.</div>"; ?>
            <?php if ($_GET['status'] == 'edited') echo "<div class='alert alert-success'>Registro actualizado correctamente.</div>"; ?>
        <?php endif; ?>

        <div id="form-upload-container">
            <h3 style="margin-top:0; margin-bottom:20px; border-bottom:1px solid #eee; padding-bottom:10px;">Subir Nuevo Documento</h3>
            
            <form action="subir.php" method="POST" enctype="multipart/form-data">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Título del Documento:</label>
                        <input type="text" name="titulo" required placeholder="Ej: Informe Técnico 001">
                    </div>
                    
                    <div class="form-group">
                        <label>Fecha de Publicación:</label>
                        <input type="date" name="fecha_publicacion" required>
                    </div>

                    <?php if ($es_super_admin): ?>
                    <div class="form-group">
                        <label>Área de Competencia:</label>
                        <select name="id_area_competencia" required>
                            <option value="">-- Seleccione --</option>
                            <?php foreach ($lista_areas as $area): ?>
                                <option value="<?php echo $area['id']; ?>">
                                    <?php echo htmlspecialchars($area['nombre_area']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php else: ?>
                        <input type="hidden" name="id_area_competencia" value="<?php echo $id_area_asignada_logueada; ?>">
                    <?php endif; ?>

                    <div class="form-group">
                        <label>Tipo de Documento:</label>
                        <select name="id_tipo_documento" required>
                            <option value="">-- Seleccione Tipo --</option>
                            <?php foreach ($lista_tipos as $tipo): ?>
                                <option value="<?php echo $tipo['id']; ?>">
                                    <?php echo htmlspecialchars($tipo['nombre_tipo']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small style="font-size:11px;"><a href="tipos.php" style="color:#0056b3;">+ Gestionar Tipos</a></small>
                    </div>

                    <div class="form-group full-width">
                        <label>Descripción:</label>
                        <textarea name="descripcion" rows="2"></textarea>
                    </div>

                    <div class="form-group full-width">
                        <label>Archivo (PDF):</label>
                        <input type="file" name="archivo" required>
                    </div>
                </div>
                
                <div style="margin-top: 20px; text-align: right;">
                    <button type="button" onclick="toggleForm()" style="padding: 10px 20px; background: #ccc; border:none; border-radius:4px; cursor:pointer; font-family: 'Poppins', sans-serif; font-weight: 500;">Cancelar</button>
                    <button type="submit" style="padding: 10px 20px; background: #28a745; color:white; border:none; border-radius:4px; cursor:pointer; margin-left:10px; font-family: 'Poppins', sans-serif; font-weight: 500;">Guardar Publicación</button>
                </div>
            </form>
        </div>

        <div class="filter-bar">
            <h3 style="margin-top:0; margin-bottom:15px; font-size:15px; color:#333; text-transform:uppercase; letter-spacing:0.5px;">
                <i class="fa-solid fa-filter" style="margin-right:5px; color:#f39c12;"></i> Filtros de Búsqueda
            </h3>
            <form action="dashboard.php" method="GET" class="filter-form">
                
                <div class="filter-item" style="flex: 2;">
                    <label>Palabra Clave</label>
                    <input type="text" name="buscar" class="filter-control" placeholder="Título, descripción..." value="<?php echo htmlspecialchars($termino_busqueda); ?>">
                </div>

                <?php if ($es_super_admin): ?>
                <div class="filter-item">
                    <label>Filtrar por Área</label>
                    <select name="filtro_area" class="filter-control">
                        <option value="">Todas las Áreas</option>
                        <?php 
                        $area_actual = isset($_GET['filtro_area']) ? $_GET['filtro_area'] : '';
                        foreach ($lista_areas as $area): ?>
                            <option value="<?php echo $area['id']; ?>" <?php if($area_actual == $area['id']) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($area['nombre_area']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>

                <div class="filter-item">
                    <label>Tipo</label>
                    <select name="filtro_tipo" class="filter-control">
                        <option value="">Todos</option>
                        <?php foreach ($lista_tipos as $tipo): ?>
                            <option value="<?php echo $tipo['id']; ?>" <?php if($filtro_tipo == $tipo['id']) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($tipo['nombre_tipo']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="filter-item">
                    <label>Orden</label>
                    <select name="orden" class="filter-control">
                        <option value="DESC" <?php if($orden == 'DESC') echo 'selected'; ?>>Más Recientes</option>
                        <option value="ASC" <?php if($orden == 'ASC') echo 'selected'; ?>>Más Antiguos</option>
                    </select>
                </div>
                
                <div style="display:flex; gap:10px;">
                    <button type="submit" class="btn-apply-filter">Aplicar</button>
                    
                    <?php if (!empty($termino_busqueda) || !empty($filtro_tipo) || (isset($_GET['filtro_area']) && !empty($_GET['filtro_area'])) || $orden == 'ASC'): ?>
                        <a href="dashboard.php" class="btn-clear-filter">Limpiar</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 50px; text-align:center;">Nº</th>
                            <th>Título</th>
                            <th>Tipo</th>
                            <?php if ($es_super_admin) echo "<th>Área</th>"; ?>
                            <th>Fecha</th>
                            <th style="text-align: center;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($resultado_gestion->num_rows > 0): ?>
                            <?php while($fila = $resultado_gestion->fetch_assoc()): ?>
                                <tr>
                                    <td style="font-weight:bold; color:#777; text-align:center;">
                                        <?php 
                                        if ($es_super_admin) {
                                            echo $fila['id'];
                                        } else {
                                            echo $fila['nro_publicacion_area'];
                                        }
                                        ?>
                                    </td>
                                    
                                    <td>
                                        <strong><?php echo htmlspecialchars($fila['titulo']); ?></strong>
                                    </td>
                                    <td>
                                        <span class="badge-tipo">
                                            <?php echo !empty($fila['nombre_tipo']) ? htmlspecialchars($fila['nombre_tipo']) : 'N/A'; ?>
                                        </span>
                                    </td>
                                    
                                    <?php if ($es_super_admin): ?>
                                        <td>
                                            <?php
                                            $clase_area = 'area-def';
                                            $nombre_a = strtolower($fila['nombre_area']);
                                            
                                            if (strpos($nombre_a, 'minería') !== false) $clase_area = 'area-mineria';
                                            elseif (strpos($nombre_a, 'hidro') !== false) $clase_area = 'area-hidro';
                                            elseif (strpos($nombre_a, 'ambien') !== false) $clase_area = 'area-amb';
                                            elseif (strpos($nombre_a, 'elect') !== false) $clase_area = 'area-elec';
                                            elseif (strpos($nombre_a, 'fisc') !== false) $clase_area = 'area-fisc';
                                            ?>
                                            <span class="badge-area <?php echo $clase_area; ?>">
                                                <?php echo htmlspecialchars($fila['nombre_area']); ?>
                                            </span>
                                        </td>
                                    <?php endif; ?>
                                    
                                    <td><?php echo date("d/m/Y", strtotime($fila['fecha_publicacion'])); ?></td>
                                    
                                    <td style="text-align: center; white-space: nowrap;">
                                        <a href="../uploads/<?php echo htmlspecialchars($fila['nombre_archivo']); ?>" target="_blank" class="action-btn btn-view" title="Ver Documento">
                                            <i class="fa-regular fa-eye"></i>
                                        </a>
                                        
                                        <a href="editar_informe.php?id=<?php echo $fila['id']; ?>" class="action-btn btn-edit" title="Editar">
                                            <i class="fa-solid fa-pencil"></i>
                                        </a>
                                        
                                        <a href="eliminar_informe.php?id=<?php echo $fila['id']; ?>" class="action-btn btn-delete" title="Eliminar" onclick="return confirm('¿Confirma eliminar este registro?');">
                                            <i class="fa-solid fa-xmark"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align:center; padding: 30px; color: #999;">
                                    No se encontraron publicaciones con los filtros aplicados.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div style="margin-top: 20px; display: flex; justify-content: space-between; align-items: center; color: #777; font-size: 14px;">
            <div>Mostrando <?php echo $resultado_gestion->num_rows; ?> resultados</div>
        </div>

    </main>
</div>

<script>
    // Mostrar/Ocultar Formulario
    function toggleForm() {
        var form = document.getElementById('form-upload-container');
        if (form.style.display === 'none' || form.style.display === '') {
            form.style.display = 'block';
        } else {
            form.style.display = 'none';
        }
    }

    // Mostrar/Ocultar Sidebar en Móvil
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