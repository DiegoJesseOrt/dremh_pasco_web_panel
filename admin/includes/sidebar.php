<aside class="sidebar" id="mySidebar">
    
    <?php
    // Lógica de visualización del perfil en el sidebar
    
    if ($es_super_admin) {
        $titulo_panel = "Panel de Administrador";
        $icono_avatar = "fa-user-tie"; 
    } else {
        $titulo_panel = "Panel de " . (isset($rol_usuario_logueado) ? $rol_usuario_logueado : 'Usuario');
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
            <?php echo htmlspecialchars(isset($rol_usuario_logueado) ? $rol_usuario_logueado : ''); ?>
        </div>

    </div>
    
    <a href="logout.php" class="nav-link-logout">
        <i class="fa-solid fa-right-from-bracket" style="margin-right: 10px;"></i> Cerrar Sesión
    </a>
</aside>