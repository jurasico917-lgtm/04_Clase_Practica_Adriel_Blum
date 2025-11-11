<?php
// docente/lugares.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/funciones.php';

// Verificar sesión del docente
verificar_sesion('docente');

// ----- AGREGAR -----
if (isset($_POST['accion']) && $_POST['accion'] === 'agregar') {
    $nombre = limpiar($_POST['nombre'] ?? '');
    $direccion = limpiar($_POST['direccion'] ?? '');

    if ($nombre !== '') {
        $stmt = $pdo->prepare("INSERT INTO lugares (nombre, direccion, creado_en) VALUES (:nombre, :direccion, NOW())");
        $stmt->execute(['nombre' => $nombre, 'direccion' => $direccion]);
    }

    redirigir('lugares.php');
}

// ----- EDITAR -----
if (isset($_POST['accion']) && $_POST['accion'] === 'editar') {
    $id = (int) ($_POST['id'] ?? 0);
    $nombre = limpiar($_POST['nombre'] ?? '');
    $direccion = limpiar($_POST['direccion'] ?? '');

    if ($id > 0 && $nombre !== '') {
        $stmt = $pdo->prepare("UPDATE lugares SET nombre = :nombre, direccion = :direccion, actualizado_en = NOW() WHERE id = :id");
        $stmt->execute(['nombre' => $nombre, 'direccion' => $direccion, 'id' => $id]);
    }

    redirigir('lugares.php');
}

// ----- ELIMINAR -----
if (isset($_GET['eliminar'])) {
    $id = (int) $_GET['eliminar'];
    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE lugares SET eliminado_en = NOW() WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
    redirigir('lugares.php');
}

// ----- LISTAR -----
$stmt = $pdo->query("SELECT * FROM lugares WHERE eliminado_en IS NULL ORDER BY nombre ASC");
$lugares = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lugares Educativos</title>
    <link rel="stylesheet" href="../includes/estilo.css">
</head>
<body>
<div class="container card">
  <h2>🏫 Gestión de Lugares Educativos</h2>
  <p class="small">Administra los centros o instituciones donde impartes clases.</p>
  <a href="panel.php" class="small">⬅ Volver al panel</a>
  <hr>

  <!-- FORMULARIO AGREGAR -->
  <h3>Agregar nuevo lugar educativo</h3>
  <form method="POST" class="formulario">
    <input type="hidden" name="accion" value="agregar">

    <label for="nombre">Nombre del lugar:</label>
    <input type="text" id="nombre" name="nombre" placeholder="Ej. Colegio Nacional" required>

    <label for="direccion">Dirección:</label>
    <input type="text" id="direccion" name="direccion" placeholder="Dirección (opcional)">

    <button type="submit" class="btn">💾 Guardar</button>
  </form>

  <hr>

  <!-- LISTADO -->
  <h3>Listado de lugares</h3>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Dirección</th>
        <th>Acción</th>
      </tr>
    </thead>
    <tbody>
      <?php if (count($lugares) === 0): ?>
        <tr><td colspan="4" style="text-align:center;">No hay lugares registrados.</td></tr>
      <?php else: ?>
        <?php foreach ($lugares as $l): ?>
          <tr>
            <td><?= (int)$l['id'] ?></td>
            <td><?= htmlspecialchars($l['nombre']) ?></td>
            <td><?= htmlspecialchars($l['direccion']) ?></td>
            <td>
              <a href="lugares.php?editar=<?= $l['id'] ?>" class="btn">✏️ Editar</a>
              <a href="lugares.php?eliminar=<?= $l['id'] ?>" class="btn danger" onclick="return confirm('¿Eliminar este lugar educativo?')">🗑️ Eliminar</a>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>

  <?php
  // ----- FORMULARIO EDITAR -----
  if (isset($_GET['editar'])):
      $id = (int) $_GET['editar'];
      $stmt = $pdo->prepare("SELECT * FROM lugares WHERE id = :id AND eliminado_en IS NULL");
      $stmt->execute(['id' => $id]);
      $lugar = $stmt->fetch(PDO::FETCH_ASSOC);
      if ($lugar):
  ?>
  <hr>
  <h3>Editar lugar educativo</h3>
  <form method="POST" class="formulario">
    <input type="hidden" name="accion" value="editar">
    <input type="hidden" name="id" value="<?= (int)$lugar['id'] ?>">

    <label for="nombre_edit">Nombre del lugar:</label>
    <input type="text" id="nombre_edit" name="nombre" value="<?= htmlspecialchars($lugar['nombre']) ?>" required>

    <label for="direccion_edit">Dirección:</label>
    <input type="text" id="direccion_edit" name="direccion" value="<?= htmlspecialchars($lugar['direccion']) ?>">

    <button type="submit" class="btn">🔄 Actualizar</button>
  </form>
  <?php
      endif;
  endif;
  ?>
</div>
</body>
</html>
