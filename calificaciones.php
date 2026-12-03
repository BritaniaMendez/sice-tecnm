<?php
require_once 'conexion.php';

$mensaje = '';
$error = '';

$stmtAlumnos = $pdo->prepare("SELECT id_alumno, num_control, nombre_completo FROM alumnos ORDER BY nombre_completo ASC");
$stmtAlumnos->execute();
$alumnos = $stmtAlumnos->fetchAll();

$stmtAsignaturas = $pdo->prepare("SELECT id_asignatura, clave, nombre FROM asignaturas ORDER BY nombre ASC");
$stmtAsignaturas->execute();
$asignaturas = $stmtAsignaturas->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_alumno = (int) ($_POST['id_alumno'] ?? 0);
    $id_asignatura = (int) ($_POST['id_asignatura'] ?? 0);
    $periodo = trim($_POST['periodo'] ?? '');
    $promedio_final = (float) ($_POST['promedio_final'] ?? 0);
    $estatus = trim($_POST['estatus'] ?? 'NA');

    if ($id_alumno <= 0 || $id_asignatura <= 0 || $periodo === '') {
        $error = 'Selecciona un alumno, una asignatura y escribe el periodo.';
    } else {
        try {
            $sql = "INSERT INTO calificaciones (id_alumno, id_asignatura, periodo, promedio_final, estatus)
                    VALUES (:id_alumno, :id_asignatura, :periodo, :promedio_final, :estatus)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':id_alumno' => $id_alumno,
                ':id_asignatura' => $id_asignatura,
                ':periodo' => $periodo,
                ':promedio_final' => $promedio_final,
                ':estatus' => $estatus,
            ]);
            $mensaje = 'Calificación guardada correctamente.';
        } catch (PDOException $e) {
            $error = 'Error al guardar calificación: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Calificaciones - SICE TecNM</title>
</head>
<body>
    <h2>Registrar Calificación</h2>
    <p><a href="registro.php">Registrar alumno</a> | <a href="consulta.php">Consultar alumnos</a></p>

    <?php if ($mensaje !== ''): ?>
        <p style="color: green;"><?= htmlspecialchars($mensaje) ?></p>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Alumno:</label><br>
        <select name="id_alumno" required>
            <option value="">Selecciona un alumno</option>
            <?php foreach ($alumnos as $alumno): ?>
                <option value="<?= htmlspecialchars($alumno['id_alumno']) ?>">
                    <?= htmlspecialchars($alumno['num_control'] . ' - ' . $alumno['nombre_completo']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Asignatura:</label><br>
        <select name="id_asignatura" required>
            <option value="">Selecciona una asignatura</option>
            <?php foreach ($asignaturas as $asignatura): ?>
                <option value="<?= htmlspecialchars($asignatura['id_asignatura']) ?>">
                    <?= htmlspecialchars($asignatura['clave'] . ' - ' . $asignatura['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Periodo (ej. 2026-2):</label><br>
        <input type="text" name="periodo" value="2026-2" required><br><br>

        <label>Promedio final:</label><br>
        <input type="number" step="0.01" min="0" max="100" name="promedio_final" required><br><br>

        <label>Estatus:</label><br>
        <select name="estatus">
            <option value="Aprobado">Aprobado</option>
            <option value="NA">NA</option>
        </select><br><br>

        <button type="submit">Guardar calificación</button>
    </form>
</body>
</html>