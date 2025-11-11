<?php
session_start();

function verificar_sesion($rol_requerido = null) {
    if (!isset($_SESSION['usuario'])) {
        header('Location: ../index.php');
        exit;
    }
    if ($rol_requerido && $_SESSION['usuario']['rol'] !== $rol_requerido) {
        echo "<h3>❌ No tienes permisos para acceder a esta sección.</h3>";
        exit;
    }
}
?>
