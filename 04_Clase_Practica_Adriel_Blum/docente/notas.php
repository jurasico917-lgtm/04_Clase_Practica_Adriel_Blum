<?php
// docente/notas.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/funciones.php';

// Verificar sesión
verificar_sesion('docente');

// ----- OBTENER DATOS -----
$estudiantes = $pdo->query("
    SELECT id, nombre 
    FROM usuarios
    WHERE rol = 'estudiante' AND eliminado_en IS NULL
    ORDER BY nombre ASC
")->fetchAll(PDO::FETCH_ASSOC);

$asignaturas = $pdo->query("
    SELECT id, nombre 
    FROM asignaturas 
    WHERE eliminado_en IS NULL 
    ORDER BY nombre ASC
")->fetchAll(PDO::FETCH_ASSOC);

$lugares = $pdo->query("
    SELECT id, nombre 
    FROM lugares 
    WHERE eliminado_en IS NULL 
    ORDER BY nombre ASC
")->fetchAll(PDO::FETCH_ASSOC);

// ----- GUARDAR / ACTUALIZAR NOTA -----
if (isset($_POST['accion']) && $_POST['accion'] === 'guardar') {
    $id_estudiante = (int) $_POST['id_estudiante'];
    $id_asignatura = (int) $_POST['id_asignatura'];
    $id_lugar = (int) $_POST['id_lugar'];
    $nota_teoria = (float) $_POST['nota_teoria'];
    $nota_practica = (float) $_POST['nota_practica'];

    $stmt = $pdo->prepare("
        SELECT id 
        FROM notas 
        WHERE id_estudiante = :e AND id_asignatura = :a AND id_lugar = :l AND eliminado_en IS NULL
    ");
    $stmt->execute(['e' => $id_estudiante, 'a' => $id_asignatura, 'l' => $id_lugar]);

    if ($stmt->rowCount() > 0) {
        $nota_id = $stmt->fetch(PDO::FETCH_ASSOC)['id'];
        $stmt = $pdo->prepare("
            UPDATE notas 
            SET nota_teoria = :t, nota_practica = :p, actualizado_en = NOW() 
            WHERE id = :id
        ");
        $stmt->execute([
            't' => $nota_teoria,
            'p' => $nota_practica,
            'id' => $nota_id
        ]);
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO notas (id_estudiante, id_asignatura, id_lugar, nota_teoria, nota_practica, creado_en)
            VALUES (:e, :a, :l, :t, :p, NOW())
        ");
        $stmt->execute([
            'e' => $id_estudiante,
            'a' => $id_asignatura,
            'l' => $id_lugar,
            't' => $nota_teoria,
            'p' => $nota_practica
        ]);
    }

    redirigir('notas.php');
}

// ----- ELIMINAR NOTA -----
if (isset($_GET['eliminar'])) {
    $id = (int) $_GET['eliminar'];
    $stmt = $pdo->prepare("UPDATE notas SET eliminado_en = NOW() WHERE id = :id");
    $stmt->execute(['id' => $id]);
    redirigir('notas.php');
}

// ----- LISTAR NOTAS -----
$query = "
SELECT n.id, 
       u.nombre AS estudiante, 
       a.nombre AS asignatura, 
       l.nombre AS lugar, 
       n.nota_teoria, 
       n.nota_practica, 
       n.creado_en
FROM notas n
JOIN usuarios u ON u.id = n.id_estudiante
JOIN asignaturas a ON a.id = n.id_asignatura
JOIN lugares l ON l.id = n.id_lugar
WHERE n.eliminado_en IS NULL
ORDER BY u.nombre ASC, a.nombre ASC
";
$notas = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Notas</title>
    <style>
        /* 🌙 Modo oscuro elegante */
        body {
            font-family: "Segoe UI", Roboto, sans-serif;
            background-color: #121212;
            color: #e4e4e4;
            margin: 0;
            padding: 2rem;
        }
        h2, h3 {
            text-align: center;
            color: #ffffff;
        }
        a {
            color: #4da3ff;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        form, table {
            background: #1e1e1e;
            border-radius: 10px;
            padding: 1.5rem;
            margin: 2rem auto;
            width: 90%;
            max-width: 700px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.5);
        }

        /* 🔹 Estructura del formulario */
        form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        label {
            font-weight: 600;
            margin-bottom: 6px;
            color: #ddd;
        }

        select, input[type="number"] {
            width: 100%;
            padding: 10px;
            background: #2a2a2a;
            color: #e4e4e4;
            border: 1px solid #444;
            border-radius: 6px;
            font-size: 1rem;
            outline: none;
        }

        select:focus, input[type="number"]:focus {
            border-color: #4da3ff;
        }

        button {
            background: #4da3ff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.2s;
            align-self: flex-start;
        }

        button:hover {
            background: #1e8fff;
        }

        table {
            border-collapse: collapse;
            width: 90%;
            max-width: 900px;
        }
        th, td {
            border-bottom: 1px solid #333;
            padding: 10px;
            text-align: left;
        }
        th {
            background: #222;
            color: #4da3ff;
        }
        tr:hover {
            background: #2a2a2a;
        }
        .volver {
            display: inline-block;
            margin-left: 2rem;
            color: #4da3ff;
        }
        .volver:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<h2>🧾 Registro de Notas</h2>
<a href="panel.php" class="volver">⬅ Volver al panel</a>

<!-- FORMULARIO -->
<form method="POST">
    <h3>Agregar o actualizar nota</h3>
    <input type="hidden" name="accion" value="guardar">

    <div class="form-group">
        <label>Estudiante:</label>
        <select name="id_estudiante" required>
            <option value="">Seleccione</option>
            <?php foreach ($estudiantes as $e): ?>
                <option value="<?= $e['id'] ?>"><?= htmlspecialchars($e['nombre']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label>Asignatura:</label>
        <select name="id_asignatura" required>
            <option value="">Seleccione</option>
            <?php foreach ($asignaturas as $a): ?>
                <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['nombre']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label>Lugar educativo:</label>
        <select name="id_lugar" required>
            <option value="">Seleccione</option>
            <?php foreach ($lugares as $l): ?>
                <option value="<?= $l['id'] ?>"><?= htmlspecialchars($l['nombre']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label>Nota de Teoría:</label>
        <input type="number" step="0.01" name="nota_teoria" required>
    </div>

    <div class="form-group">
        <label>Nota de Práctica:</label>
        <input type="number" step="0.01" name="nota_practica" required>
    </div>

    <button type="submit">💾 Guardar Nota</button>
</form>

<!-- LISTADO -->
<h3>Listado de notas registradas</h3>
<table>
    <tr>
        <th>Estudiante</th>
        <th>Asignatura</th>
        <th>Lugar</th>
        <th>Teoría</th>
        <th>Práctica</th>
        <th>Fecha Registro</th>
        <th>Acciones</th>
    </tr>
    <?php foreach ($notas as $n): ?>
        <tr>
            <td><?= htmlspecialchars($n['estudiante']) ?></td>
            <td><?= htmlspecialchars($n['asignatura']) ?></td>
            <td><?= htmlspecialchars($n['lugar']) ?></td>
            <td><?= $n['nota_teoria'] ?></td>
            <td><?= $n['nota_practica'] ?></td>
            <td><?= $n['creado_en'] ?></td>
            <td>
                <a href="notas.php?eliminar=<?= $n['id'] ?>" onclick="return confirm('¿Eliminar esta nota?')">🗑️ Eliminar</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
