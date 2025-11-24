<?php
require_once 'auth_check.php';
require_once '../config/db_config.php';

// Datos del usuario para la sidebar
$nombre_usuario_logueado = $_SESSION['usuario_nombre'];
$es_super_admin = is_null($_SESSION['id_area_asignada']);

// --- LÓGICA: AGREGAR NUEVO TIPO ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['nuevo_tipo'])) {
    $nuevo = $conn->real_escape_string($_POST['nuevo_tipo']);
    if (!empty($nuevo)) {
        $conn->query("INSERT INTO tipos_documento (nombre_tipo) VALUES ('$nuevo')");
        header("Location: tipos.php?status=created");
        exit;
    }
}

// --- LÓGICA: ELIMINAR TIPO ---
if (isset($_GET['delete'])) {
    $id_del = intval($_GET['delete']);
    // Validar que no se esté usando antes de borrar (Opcional pero recomendado)
    // Por ahora borramos directo
    $conn->query("DELETE FROM tipos_documento WHERE id = $id_del");
    header("Location: tipos.php?status=deleted");
    exit;
}

// Consultar todos los tipos
$tipos = $conn->query("SELECT * FROM tipos_documento ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Tipos - DREMH Admin</title>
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
        .brand img { width: 80px; background: white; border-radius: 50%; padding: 2px; }
        .brand h3 { font-size: 18px; margin: 10px 0 0 0; font-weight: 600; }

        .user-panel { display: flex; align-items: center; margin-bottom: 20px; }
        .user-avatar { width: 40px; height: 40px; background: #17a2b8; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; margin-right: 10px; }
        .user-info span { display: block; font-size: 14px; }
        .user-info small { font-size: 11px; color: #b8c7ce; }

        .btn-back { background: #4b545c; color: white; text-decoration: none; padding: 10px; border-radius: 4px; display: flex; align-items: center; margin-bottom: 10px; transition: 0.3s; }
        .btn-back:hover { background: #606a72; }
        .btn-back i { margin-right: 10px; }

        .nav-link-logout { margin-top: auto; color: #ff6b6b; text-decoration: none; display: flex; align-items: center; padding: 10px; transition: 0.3s; }
        .nav-link-logout:hover { background: rgba(255,255,255,0.1); border-radius: 4px; }

        /* --- MAIN CONTENT --- */
        .main-content { flex: 1; padding: 20px 40px; overflow-y: auto; width: 100%; transition: 0.3s; }
        
        .content-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .page-title h1 { font-size: 24px; margin: 0; color: #333; }
        .page-title span { font-size: 14px; color: #777; }

        /* --- CARD & FORM --- */
        .card { background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 25px; margin-bottom: 25px; }
        
        .form-inline { display: flex; gap: 15px; align-items: flex-end; }
        .form-group { flex-grow: 1; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 500; font-size: 14px; color: #555; }
        .form-control { width: 100%; padding: 10px 15px; border: 1px solid #ddd; border-radius: 6px; font-family: 'Poppins', sans-serif; font-size: 14px; }
        
        .btn-save { padding: 10px 25px; background: #28a745; color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600; height: 42px; display: flex; align-items: center; gap: 8px; white-space: nowrap; }
        .btn-save:hover { background: #218838; }

        /* --- TABLA --- */
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; min-width: 500px; }
        thead { background-color: #f8f9fa; color: #333; border-bottom: 2px solid #eee; }
        th { text-align: left; padding: 15px; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; }
        tbody tr { border-bottom: 1px solid #eee; transition: background 0.2s; }
        tbody tr:hover { background-color: #f9f9f9; }
        td { padding: 15px; font-size: 14px; color: #555; vertical-align: middle; }

        .btn-delete {
            display: inline-flex; align-items: center; justify-content: center;
            width: 32px; height: 32px; border-radius: 4px; 
            background-color: #ffebee; color: #dc3545; 
            text-decoration: none; transition: 0.2s;
        }
        .btn-delete:hover { background-color: #dc3545; color: white; }

        /* ALERTAS */
        .alert { padding: 15px; margin-bottom: 20px; border-radius: 6px; font-size: 14px; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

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
            
            /* Ajuste de Formulario Horizontal a Vertical */
            .form-inline { flex-direction: column; align-items: stretch; gap: 10px; }
            .btn-save { width: 100%; justify-content: center; }
            
            .overlay.active { display: block; }
        }
    </style>
</head>
<body>

<div class="overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<div class="dashboard-wrapper">

    <aside class="sidebar" id="mySidebar">
        <div class="brand">
            <img src="../assets/img/dremhlogo.png" alt="Logo"> 
            <h3>DREMH Panel</h3>
        </div>

        <div class="user-panel">
            <div class="user-avatar">
                <i class="fa-solid fa-tags"></i>
            </div>
            <div class="user-info">
                <span>Gestión</span>
                <small>Configuración</small>
            </div>
        </div>

        <a href="dashboard.php" class="btn-back">
            <i class="fa-solid fa-arrow-left"></i> Volver al Dashboard
        </a>
        
        <div style="margin-top: auto; font-size: 12px; color: #777; text-align: center;">
            DREMH Pasco &copy; <?php echo date('Y'); ?>
        </div>
    </aside>

    <main class="main-content">
        
        <div class="mobile-header">
            <span>GESTIÓN DE TIPOS</span>
            <button class="menu-toggle" onclick="toggleSidebar()">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
        
        <div class="content-header">
            <div class="page-title">
                <h1>Tipos de Publicación</h1>
                <span>Administra las categorías de documentos disponibles</span>
            </div>
        </div>

        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] == 'created'): ?>
                <div class="alert alert-success">
                    <i class="fa-solid fa-check-circle"></i> Nuevo tipo de documento agregado correctamente.
                </div>
            <?php endif; ?>
            <?php if ($_GET['status'] == 'deleted'): ?>
                <div class="alert alert-danger">
                    <i class="fa-solid fa-trash"></i> El tipo de documento ha sido eliminado.
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="card">
            <h3 style="margin-top:0; margin-bottom:20px; font-size:16px; color:#333;">Agregar Nuevo Tipo</h3>
            <form method="POST" class="form-inline">
                <div class="form-group">
                    <label for="nuevo_tipo">Nombre del Tipo (Ej: Circular, Oficio):</label>
                    <input type="text" id="nuevo_tipo" name="nuevo_tipo" class="form-control" placeholder="Escribe el nombre aquí..." required>
                </div>
                <button type="submit" class="btn-save">
                    <i class="fa-solid fa-plus"></i> Agregar
                </button>
            </form>
        </div>

        <div class="card">
            <h3 style="margin-top:0; margin-bottom:15px; font-size:16px; color:#333;">Tipos Existentes</h3>
            
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 60px;">ID</th>
                            <th>Nombre del Tipo de Documento</th>
                            <th style="width: 100px; text-align: center;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($tipos->num_rows > 0): ?>
                            <?php while($row = $tipos->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <span style="background:#eee; padding:2px 6px; border-radius:4px; font-size:12px; font-weight:bold;">
                                        <?php echo $row['id']; ?>
                                    </span>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($row['nombre_tipo']); ?></strong>
                                </td>
                                <td style="text-align: center;">
                                    <a href="tipos.php?delete=<?php echo $row['id']; ?>" class="btn-delete" title="Eliminar Tipo" onclick="return confirm('¿Estás seguro de eliminar este tipo? Esto podría afectar a los documentos que ya lo usan.');">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" style="text-align:center; padding:30px; color:#999;">No hay tipos registrados.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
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