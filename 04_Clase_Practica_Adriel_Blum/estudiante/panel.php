<?php
// estudiante/panel.php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/funciones.php';

// Verificar sesión del estudiante
verificar_sesion('estudiante');

// Obtener información del estudiante
$id_estudiante = $_SESSION['usuario']['id'];
$nombre_estudiante = $_SESSION['usuario']['nombre'];

// Consultar sus calificaciones
$stmt = $pdo->prepare("
SELECT a.nombre AS asignatura, l.nombre AS lugar, 
       n.nota_teoria, n.nota_practica, n.creado_en, n.actualizado_en
FROM notas n
JOIN asignaturas a ON n.id_asignatura = a.id
JOIN lugares l ON n.id_lugar = l.id
WHERE n.id_estudiante = :id AND n.eliminado_en IS NULL
ORDER BY l.nombre, a.nombre
");
$stmt->execute(['id' => $id_estudiante]);
$notas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel del Estudiante</title>
    <style>
        /* 🌙 Estilo oscuro moderno */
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
        .contenedor {
            background: #1e1e1e;
            border-radius: 10px;
            padding: 1.5rem;
            margin: 2rem auto;
            width: 90%;
            max-width: 900px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.5);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #333;
        }
        th {
            background: #222;
            color: #4da3ff;
        }
        tr:hover {
            background-color: #2a2a2a;
        }
        .cerrar {
            display: inline-block;
            margin-left: 2rem;
            color: #4da3ff;
        }
        .cerrar:hover {
            text-decoration: underline;
        }
        p {
            text-align: center;
            color: #ccc;
        }
        .promedio {
            font-weight: bold;
            color: #4da3ff;
        }
        /* 📱 Adaptación móvil */
        @media (max-width: 700px) {
            body {
                padding: 1rem;
            }
            table, thead, tbody, th, td, tr {
                display: block;
            }
            th {
                display: none;
            }
            tr {
                margin-bottom: 1rem;
                border: 1px solid #333;
                border-radius: 6px;
                padding: 10px;
                background: #1a1a1a;
            }
            td {
                border: none;
                display: flex;
                justify-content: space-between;
                padding: 6px 0;
            }
            td::before {
                content: attr(data-label);
                font-weight: bold;
                color: #4da3ff;
            }
        }
    </style>
</head>
<body>

<h2>🎓 Bienvenido, <?= htmlspecialchars($nombre_estudiante) ?></h2>
<a href="../index.php" class="cerrar">🚪 Cerrar sesión</a>

<div class="contenedor">
    <h3>📚 Tus Calificaciones</h3>

    <?php if (count($notas) > 0): ?>
    <table>
        <tr>
            <th>Lugar Educativo</th>
            <th>Asignatura</th>
            <th>Teoría</th>
            <th>Práctica</th>
            <th>Promedio</th>
            <th>Fecha Registro</th>
        </tr>
        <?php foreach ($notas as $n): ?>
            <?php $promedio = round(($n['nota_teoria'] + $n['nota_practica']) / 2, 2); ?>
            <tr>
                <td data-label="Lugar Educativo"><?= htmlspecialchars($n['lugar']) ?></td>
                <td data-label="Asignatura"><?= htmlspecialchars($n['asignatura']) ?></td>
                <td data-label="Teoría"><?= $n['nota_teoria'] ?></td>
                <td data-label="Práctica"><?= $n['nota_practica'] ?></td>
                <td data-label="Promedio" class="promedio"><?= $promedio ?></td>
                <td data-label="Fecha Registro"><?= $n['creado_en'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <?php else: ?>
        <p>No tienes calificaciones registradas aún.</p>
    <?php endif; ?>
</div>

</body>
</html>
