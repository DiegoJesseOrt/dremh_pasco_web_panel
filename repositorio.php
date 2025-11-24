<?php 
require_once 'config/db_config.php';

// --- 1. VALIDACIÓN Y DATOS ---
$area_slug = isset($_GET['area']) ? $conn->real_escape_string($_GET['area']) : '';

if (empty($area_slug)) {
    die("Error: URL incompleta. Especifique un área.");
}

$sql_area = "SELECT * FROM areas WHERE slug_area = '$area_slug' LIMIT 1";
$res_area = $conn->query($sql_area);
$datos_area = $res_area->fetch_assoc();

if (!$datos_area) {
    die("Error: Área no encontrada.");
}

// --- 2. CONFIGURACIÓN VISUAL ---
$config_visual = [
    'mineria' => ['color' => '#f58220', 'img' => 'fondo_mineria.jpg'],
    'hidrocarburos' => ['color' => '#0056b3', 'img' => 'fondo_hidrocarburos.jpg'],
    'asuntos_ambientales' => ['color' => '#28a745', 'img' => 'fondo_ambiental.jpg'],
    'electricidad' => ['color' => '#ffc107', 'img' => 'fondo_electricidad.jpg'],
    'fiscalizacion' => ['color' => '#dc3545', 'img' => 'fondo_fiscalizacion.jpg'],
];

$estilo = isset($config_visual[$area_slug]) ? $config_visual[$area_slug] : ['color' => '#666', 'img' => 'fondo_general.jpg'];

// Obtener Tipos
$query_tipos = "SELECT * FROM tipos_documento ORDER BY id ASC";
$res_tipos = $conn->query($query_tipos);

// --- 3. FILTROS ---
$where_clauses = ["P.id_area_competencia = " . $datos_area['id']];

$busqueda = "";
if (isset($_GET['busqueda']) && !empty($_GET['busqueda'])) {
    $busqueda = $conn->real_escape_string($_GET['busqueda']);
    $where_clauses[] = "(P.titulo LIKE '%$busqueda%' OR P.descripcion LIKE '%$busqueda%')";
}

$filtro_tipo = "";
if (isset($_GET['tipo']) && !empty($_GET['tipo'])) {
    $filtro_tipo = intval($_GET['tipo']);
    $where_clauses[] = "P.id_tipo_documento = $filtro_tipo";
}

// SQL Modificado para traer la fecha de modificación
$sql = "SELECT P.*, T.nombre_tipo, P.ultima_modificacion 
        FROM publicaciones P 
        LEFT JOIN tipos_documento T ON P.id_tipo_documento = T.id";

if (count($where_clauses) > 0) {
    $sql .= " WHERE " . implode(" AND ", $where_clauses);
}

$orden = (isset($_GET['orden']) && $_GET['orden'] == 'antiguos') ? "ASC" : "DESC";
$sql .= " ORDER BY P.fecha_publicacion $orden, P.id $orden";

$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($datos_area['nombre_area']); ?> - DREMH</title>
    
    <link rel="icon" href="assets/img/dremhlogoicon.png" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: <?php echo $estilo['color']; ?>;
            --text: #333;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Open Sans', sans-serif; background-color: #fcfcfc; color: var(--text); }

        /* HEADER Y HERO FUSIONADOS */
        .hero-wrapper {
            /* Imagen de fondo fija */
            background: linear-gradient(to bottom, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.6) 100%), url('assets/img/mina2.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            padding-bottom: 50px;
        }

        /* NAV TRANSPARENTE */
        .top-nav {
            background: transparent; /* Fondo transparente */
            padding: 20px 5%;
            display: flex; justify-content: space-between; align-items: center;
            /*border-bottom: 1px solid rgba(255,255,255,0.1);*/
        }
        .brand { display: flex; align-items: center; gap: 10px; text-decoration: none; color: white; }
        .brand img { height: 75px; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.5)); border-radius: 50%;}
        .brand div h1 { font-size: 15px; font-weight: 800; font-family: 'Montserrat', sans-serif; line-height: 1.2; text-shadow: 0 2px 4px rgba(0,0,0,0.5); }
        .brand div p { font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: rgba(255,255,255,0.8); }
        
        .btn-admin { 
            font-size: 12px; font-weight: 700; 
            color: white; border: 1px solid rgba(255,255,255,0.5); 
            padding: 8px 20px; border-radius: 20px; 
            text-decoration: none; transition: 0.3s; 
            backdrop-filter: blur(5px);
        }
        .btn-admin:hover { background: white; color: #333; }

        /* HERO CONTENT */
        .hero-content {
            text-align: center; padding: 60px 20px;
        }
        .hero-content h2 { 
            font-family: 'Montserrat', sans-serif; font-size: 48px; font-weight: 800; 
            margin-bottom: 15px; text-shadow: 0 4px 10px rgba(0,0,0,0.5); 
        }
        .hero-content p { font-size: 18px; max-width: 800px; margin: 0 auto; opacity: 0.95; line-height: 1.6; }

        /* FILTROS FLOTANTES */
        .filter-bar {
            background: white; padding: 20px; border-radius: 12px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            max-width: 1000px; margin: -40px auto 40px; 
            position: relative; z-index: 10;
            display: flex; gap: 15px; align-items: center; flex-wrap: wrap;
        }
        .search-box { flex-grow: 1; position: relative; min-width: 250px; }
        .search-box i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #999; }
        .search-box input { width: 100%; padding: 12px 15px 12px 40px; border: 1px solid #eee; border-radius: 8px; outline: none; font-family: inherit; background: #f9f9f9; }
        .search-box input:focus { border-color: var(--primary); background: white; }

        .select-box select { width: 100%; padding: 12px; border: 1px solid #eee; border-radius: 8px; outline: none; background: #f9f9f9; cursor: pointer; color: #555; }
        .select-box select:focus { border-color: var(--primary); background: white; }

        /* LISTA */
        .container { max-width: 1000px; margin: 0 auto; padding: 0 20px 60px; }
        .results-count { text-align: center; color: #888; font-size: 13px; margin-bottom: 25px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; }

        /* TARJETAS */
        .doc-card {
            background: white; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            margin-bottom: 20px; padding: 25px;
            display: flex; align-items: center; gap: 25px;
            border-left: 6px solid var(--primary);
            transition: all 0.3s ease;
        }
        .doc-card:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.08); }

        .file-icon { font-size: 36px; color: #dc3545; opacity: 0.8; } 
        
        .doc-info { flex-grow: 1; }
        .doc-title { font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 17px; color: #222; margin-bottom: 8px; line-height: 1.4; }
        .doc-meta { font-size: 12px; color: #777; display: flex; align-items: center; gap: 15px; flex-wrap: wrap; font-weight: 700;}
        .doc-type-tag { background: #eee; padding: 3px 10px; border-radius: 20px; font-weight: 700; text-transform: uppercase; font-size: 10px; color: #555; letter-spacing: 0.5px; }
        
        /* Etiqueta Dinámica: Publicado / Actualizado */
        .status-updated { color: var(--primary); font-weight: 700; }

        .btn-download {
            background: #222; color: white; text-decoration: none;
            padding: 10px 25px; border-radius: 30px; font-size: 13px; font-weight: 700;
            display: flex; align-items: center; gap: 8px; transition: 0.3s; white-space: nowrap;
        }
        .btn-download:hover { background: var(--primary); box-shadow: 0 5px 15px rgba(0,0,0,0.15); }

        footer { text-align: center; padding: 30px; border-top: 1px solid #eee; font-size: 12px; color: #999; margin-top: auto; }

        @media (max-width: 768px) {
            .hero-content h2 { font-size: 32px; }
            .filter-bar { flex-direction: column; margin: 20px; width: auto; align-items: stretch; }
            .doc-card { flex-direction: column; align-items: flex-start; gap: 15px; }
            .btn-download { width: 100%; justify-content: center; margin-top: 10px; }
            .doc-meta { gap: 10px; }
        }
    </style>
</head>
<body>

    <div class="hero-wrapper">
        
        <nav class="top-nav">
            <a href="#" class="brand">
                <img src="assets/img/logodremh.jpg" alt="Logo">
                <div>
                    <h1>DREMH PASCO</h1>
                    <p>Gobierno Regional</p>
                </div>
            </a>
            <a href="admin/index.php" class="btn-admin">
                <i class="fa-solid fa-user-lock"></i> Funcionario
            </a>
        </nav>

        <div class="hero-content">
            <h2><?php echo htmlspecialchars($datos_area['nombre_area']); ?></h2>
            <p><?php echo htmlspecialchars($datos_area['descripcion_area']); ?></p>
            <p style="margin-top:10px; font-size:13px; opacity:0.7;">Repositorio oficial de documentos, resoluciones y normativas.</p>
        </div>
    </div>

    <form action="repositorio.php" method="GET" class="filter-bar">
        <input type="hidden" name="area" value="<?php echo htmlspecialchars($area_slug); ?>">
        
        <div class="search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="busqueda" placeholder="Buscar documento..." value="<?php echo htmlspecialchars($busqueda); ?>">
        </div>

        <div class="select-box">
            <select name="tipo" onchange="this.form.submit()">
                <option value="">Todos los Tipos</option>
                <?php 
                if ($res_tipos->num_rows > 0) {
                    $res_tipos->data_seek(0);
                    while($tipo = $res_tipos->fetch_assoc()) {
                        $selected = ($filtro_tipo == $tipo['id']) ? 'selected' : '';
                        echo '<option value="'.$tipo['id'].'" '.$selected.'>'.htmlspecialchars($tipo['nombre_tipo']).'</option>';
                    }
                }
                ?>
            </select>
        </div>

        <div class="select-box" style="min-width: 150px;">
            <select name="orden" onchange="this.form.submit()">
                <option value="DESC" <?php if(isset($_GET['orden']) && $_GET['orden'] == 'DESC') echo 'selected'; ?>>Recientes</option>
                <option value="antiguos" <?php if(isset($_GET['orden']) && $_GET['orden'] == 'antiguos') echo 'selected'; ?>>Antiguos</option>
            </select>
        </div>
    </form>

    <main class="container">
        
        <div class="results-count">
            <?php echo $resultado->num_rows; ?> documentos encontrados
        </div>

        <?php if ($resultado && $resultado->num_rows > 0): ?>
            <?php while($fila = $resultado->fetch_assoc()): ?>
                <?php 
                    // --- ICONOS ---
                    $ext = strtolower(pathinfo($fila['nombre_archivo'], PATHINFO_EXTENSION));
                    $icono = 'fa-file'; $color_icono = '#777';
                    if ($ext == 'pdf') { $icono = 'fa-file-pdf'; $color_icono = '#dc3545'; }
                    elseif (in_array($ext, ['xls', 'xlsx'])) { $icono = 'fa-file-excel'; $color_icono = '#198754'; }
                    elseif (in_array($ext, ['doc', 'docx'])) { $icono = 'fa-file-word'; $color_icono = '#0d6efd'; }

                    // --- LÓGICA EXACTA DE FECHA ---
                    // Como hicimos el cambio en SQL, ahora es muy simple:
                    // Si 'ultima_modificacion' tiene datos, es porque se editó. Si es NULL, es nuevo.
                    
                    $fecha_texto = "Publicado";
                    $clase_fecha = ""; // Color gris normal
                    $fecha_mostrar = $fila['fecha_publicacion'];

                    if (!empty($fila['ultima_modificacion'])) {
                        $fecha_texto = "Actualizado";
                        $clase_fecha = "status-updated"; // Color del área
                        // Mostramos solo la fecha (Y-m-d) de la modificación
                        $fecha_mostrar = date("Y-m-d", strtotime($fila['ultima_modificacion']));
                    }
                ?>

                <div class="doc-card">
                    <i class="fa-regular <?php echo $icono; ?> file-icon" style="color: <?php echo $color_icono; ?>; flex-shrink: 0;"></i>
                    
                    <div class="doc-info" style="min-width: 0;">
                        
                        <h3 class="doc-title"><?php echo htmlspecialchars($fila['titulo']); ?></h3>
                        
                        <div style="font-size: 13px; color: #666; margin-bottom: 8px; 
                                    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; 
                                    overflow: hidden; text-overflow: ellipsis; line-height: 1.5; max-height: 3em;">
                            <?php echo htmlspecialchars($fila['descripcion']); ?>
                        </div>

                        <div class="doc-meta">
                            <span class="doc-type-tag"><?php echo htmlspecialchars($fila['nombre_tipo']); ?></span>
                            
                            <span class="<?php echo $clase_fecha; ?>">
                                <i class="fa-regular fa-calendar" style="margin-right:5px;"></i>
                                <?php echo $fecha_texto; ?>: <?php echo date("d M Y", strtotime($fecha_mostrar)); ?>
                            </span>
                        </div>
                    </div>

                    <a href="uploads/<?php echo htmlspecialchars($fila['nombre_archivo']); ?>" download class="btn-download">
                        <i class="fa-solid fa-download"></i> Descargar
                    </a>
                </div>

            <?php endwhile; ?>
        <?php else: ?>
            <div style="text-align:center; padding: 50px; color:#999;">
                <i class="fa-regular fa-folder-open" style="font-size: 40px; margin-bottom:10px;"></i>
                <p>No hay documentos disponibles.</p>
            </div>
        <?php endif; ?>

    </main>

    <footer>
        &copy; <?php echo date('Y'); ?> Dirección Regional de Energía, Minas e Hidrocarburos - Pasco
    </footer>

</body>
</html>
<?php $conn->close(); ?>