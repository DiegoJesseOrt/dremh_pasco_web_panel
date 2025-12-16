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
    $where_clauses[] = "P.id_area_competencia = " . intval($id_area_asignada_logueada);
} else {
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Dashboard - DREMH Pasco</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" href="../assets/img/dremhlogoicon.png" type="image/png">
    
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>

<div class="overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<div class="dashboard-wrapper">

    <?php include 'includes/sidebar.php'; ?>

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

<script src="../assets/js/admin.js"></script>

</body>
</html>
<?php $conn->close(); ?>