<?php
// includes/funciones.php

function limpiar($dato) {
    return htmlspecialchars(trim($dato), ENT_QUOTES, 'UTF-8');
}

function redirigir($url) {
    header("Location: $url");
    exit;
}

function mostrar_mensaje($mensaje, $tipo = 'info') {
    echo "<div class='alert alert-$tipo'>$mensaje</div>";
}
?>
