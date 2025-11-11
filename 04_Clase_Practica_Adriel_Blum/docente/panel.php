<?php
// docente/panel.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/funciones.php';

// Verificar que el usuario sea docente
verificar_sesion('docente');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Panel del Docente</title>
  <link rel="stylesheet" href="../includes/estilo.css">
</head>
<body>

<div class="container">
  <div class="card" style="text-align:center;">
    <h2>👨‍🏫 Bienvenido, <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?></h2>
    <p class="small">Seleccione una opción para continuar</p>
  </div>

  <nav class="card" style="text-align:center;">
    <ul style="list-style:none; padding:0;">
      <li><a href="estudiantes.php" class="btn">👨‍🎓 Estudiantes</a></li>
      <li><a href="asignaturas.php" class="btn">📘 Asignaturas</a></li>
      <li><a href="lugares.php" class="btn">🏫 Lugares</a></li>
      <li><a href="notas.php" class="btn">🧾 Notas</a></li>
      <li><a href="../index.php" class="btn danger">🚪 Cerrar sesión</a></li>
    </ul>
  </nav>
</div>

<footer>
  <p>© <?= date('Y') ?> Panel del Docente — Sistema de Calificaciones</p>
</footer>

</body>
</html>
