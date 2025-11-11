<?php
require_once __DIR__ . '/includes/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email AND eliminado_en IS NULL");
    $stmt->execute(['email' => $email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && md5($password) === $usuario['password']) {
        $_SESSION['usuario'] = [
            'id' => $usuario['id'],
            'nombre' => $usuario['nombre'],
            'rol' => $usuario['rol']
        ];
        if ($usuario['rol'] === 'docente') {
            header('Location: docente/panel.php');
        } else {
            header('Location: estudiante/panel.php');
        }
        exit;
    } else {
        $error = "⚠️ Credenciales incorrectas. Intente nuevamente.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio de Sesión</title>
    <link rel="stylesheet" href="includes/estilo.css">
</head>
<body>

<div class="container" style="max-width: 450px; text-align:center;">
    <h2> Sistema de Calificaciones</h2>
    <p>Ingrese con su correo y contraseña</p>

    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="email">Correo electrónico:</label>
        <input type="email" id="email" name="email" placeholder="usuario@ejemplo.com" required>

        <label for="password">Contraseña:</label>
        <input type="password" id="password" name="password" placeholder="********" required>

        <button type="submit">Ingresar</button>
    </form>
</div>

<footer>
    <p>© <?= date('Y') ?> Sistema de Calificaciones — Adriel Blum</p>
</footer>

</body>
</html>
