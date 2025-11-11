<?php
// docente/asignaturas.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/funciones.php';

// Verificar que el usuario sea docente
verificar_sesion('docente');

// ----- AGREGAR -----
if (isset($_POST['accion']) && $_POST['accion'] === 'agregar') {
    $nombre = limpiar($_POST['nombre']);
    $descripcion = limpiar($_POST['descripcion']);

    $stmt = $pdo->prepare("INSERT INTO asignaturas (nombre, descripcion) VALUES (:nombre, :descripcion)");
    $stmt->execute(['nombre' => $nombre, 'descripcion' => $descripcion]);

    redirigir('asignaturas.php');
}

// ----- EDITAR -----
if (isset($_POST['accion']) && $_POST['accion'] === 'editar') {
    $id = (int) $_POST['id'];
    $nombre = limpiar($_POST['nombre']);
    $descripcion = limpiar($_POST['descripcion']);

    $stmt = $pdo->prepare("UPDATE asignaturas SET nombre = :nombre, descripcion = :descripcion WHERE id = :id");
    $stmt->execute(['nombre' => $nombre, 'descripcion' => $descripcion, 'id' => $id]);

    redirigir('asignaturas.php');
}

// ----- ELIMINAR -----
if (isset($_GET['eliminar'])) {
    $id = (int) $_GET['eliminar'];
    $stmt = $pdo->prepare("UPDATE asignaturas SET eliminado_en = NOW() WHERE id = :id");
    $stmt->execute(['id' => $id]);
    redirigir('asignaturas.php');
}

// ----- LISTAR -----
$stmt = $pdo->query("SELECT * FROM asignaturas WHERE eliminado_en IS NULL ORDER BY nombre ASC");
$asignaturas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Asignaturas</title>
  <link rel="stylesheet" href="../includes/estilo.css">
</head>
<body>
  <div class="container card">
    <h2>📘 Gestión de Asignaturas</h2>
    <a href="panel.php" class="small">⬅ Volver al panel</a>
    <hr>

    <!-- FORMULARIO -->
    <h3>Agregar nueva asignatura</h3>
    <form method="POST" class="formulario">
      <input type="hidden" name="accion" value="agregar">

      <label>Nombre de la asignatura:</label>
      <input type="text" name="nombre" placeholder="Ejemplo: Matemáticas" required>

      <label>Descripción (opcional):</label>
      <textarea name="descripcion" placeholder="Breve descripción del contenido..."></textarea>

      <button type="submit" class="btn">💾 Guardar</button>
    </form>

    <hr>

    <!-- LISTADO -->
    <h3>Listado de asignaturas</h3>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Descripción</th>
          <th>Acción</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($asignaturas) > 0): ?>
          <?php foreach ($asignaturas as $a): ?>
            <tr>
              <td><?= $a['id'] ?></td>
              <td><?= htmlspecialchars($a['nombre']) ?></td>
              <td><?= htmlspecialchars($a['descripcion']) ?></td>
              <td>
                <a href="?eliminar=<?= $a['id'] ?>" class="btn danger" onclick="return confirm('¿Eliminar esta asignatura?')">🗑️ Eliminar</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="4" style="text-align:center;">No hay asignaturas registradas.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
