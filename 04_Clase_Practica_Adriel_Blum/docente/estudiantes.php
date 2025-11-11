<?php
// docente/estudiantes.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/funciones.php';

// Verificar que sea docente
verificar_sesion('docente');

// ----- AGREGAR ESTUDIANTE -----
if (isset($_POST['accion']) && $_POST['accion'] === 'agregar') {
    $nombre = limpiar($_POST['nombre']);
    $email = limpiar($_POST['email']);
    $password = password_hash('123456', PASSWORD_DEFAULT); // Contraseña por defecto
    $rol = 'estudiante';

    $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password, rol) 
                           VALUES (:nombre, :email, :password, :rol)");
    $stmt->execute([
        'nombre' => $nombre,
        'email' => $email,
        'password' => $password,
        'rol' => $rol
    ]);
    redirigir('estudiantes.php');
}

// ----- ELIMINAR -----
if (isset($_GET['eliminar'])) {
    $id = (int) $_GET['eliminar'];
    $stmt = $pdo->prepare("UPDATE usuarios SET eliminado_en = NOW() WHERE id = :id AND rol = 'estudiante'");
    $stmt->execute(['id' => $id]);
    redirigir('estudiantes.php');
}

// ----- EDITAR -----
if (isset($_POST['accion']) && $_POST['accion'] === 'editar') {
    $id = (int) $_POST['id'];
    $nombre = limpiar($_POST['nombre']);
    $email = limpiar($_POST['email']);

    $stmt = $pdo->prepare("UPDATE usuarios 
                           SET nombre = :nombre, email = :email 
                           WHERE id = :id AND rol = 'estudiante'");
    $stmt->execute([
        'nombre' => $nombre,
        'email' => $email,
        'id' => $id
    ]);
    redirigir('estudiantes.php');
}

// ----- CONSULTAR LISTA -----
$stmt = $pdo->query("SELECT * FROM usuarios WHERE rol = 'estudiante' AND eliminado_en IS NULL ORDER BY nombre ASC");
$estudiantes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestión de Estudiantes</title>
  <link rel="stylesheet" href="../includes/estilo.css">
</head>
<body>
  <div class="container card">
    <h2>👨‍🎓 Gestión de Estudiantes</h2>
    <a href="panel.php" class="small">⬅ Volver al panel</a>
    <hr>

    <!-- FORMULARIO -->
    <h3>Agregar nuevo estudiante</h3>
    <form method="POST">
      <input type="hidden" name="accion" value="agregar">

      <label>Nombre completo:</label>
      <input type="text" name="nombre" placeholder="Ejemplo: Juan Pérez" required>

      <label>Correo electrónico:</label>
      <input type="email" name="email" placeholder="Ejemplo: juan@email.com" required>

      <button type="submit">💾 Guardar</button>
    </form>

    <hr>

    <!-- LISTADO -->
    <h3>Listado de estudiantes</h3>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Email</th>
          <th>Acción</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($estudiantes) > 0): ?>
          <?php foreach ($estudiantes as $e): ?>
            <tr>
              <td><?= $e['id'] ?></td>
              <td><?= htmlspecialchars($e['nombre']) ?></td>
              <td><?= htmlspecialchars($e['email']) ?></td>
              <td>
                <a href="?eliminar=<?= $e['id'] ?>" class="btn danger" onclick="return confirm('¿Eliminar este estudiante?')">🗑️ Eliminar</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="4" style="text-align:center;">No hay estudiantes registrados.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
