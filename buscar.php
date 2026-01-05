<?php
include "db.php";

/* =========================
   1. RECIBIR FILTROS
========================= */

$dni   = trim($_GET['dni']   ?? '');
$anio  = trim($_GET['anio']  ?? '');
$grado = trim($_GET['grado'] ?? '');

/* =========================
   2. CONSTRUIR CONDICIONES
========================= */

$where = [];

if ($dni !== '') {
    $dni_safe = $conexion->real_escape_string($dni);
    $where[] = "dni LIKE '%$dni_safe%'";
}

if ($anio !== '') {
    $anio_safe = intval($anio);
    $where[] = "anio = $anio_safe";
}

if ($grado !== '') {
    $grado_safe = $conexion->real_escape_string($grado);
    $where[] = "grado LIKE '%$grado_safe%'";
}

/* =========================
   3. ARMAR CONSULTA
========================= */

$sql = "SELECT * FROM matriculas";

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY anio DESC, grado ASC";

$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Buscar Matrículas</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>

<div class="container">

    <h1>Buscar Matrículas APAFA</h1>

    <!-- FORMULARIO DE FILTROS -->
    <form method="GET" action="buscar.php">

        <label for="dni">DNI del Apoderado</label>
        <input type="text" id="dni" name="dni" maxlength="8" value="<?= htmlspecialchars($dni) ?>">

        <label for="anio">Año</label>
        <input type="number" id="anio" name="anio" value="<?= htmlspecialchars($anio) ?>">

        <label for="grado">Grado</label>
        <input type="text" id="grado" name="grado" value="<?= htmlspecialchars($grado) ?>">

        <button type="submit">Filtrar</button>
        <a href="buscar.php" style="margin-left:15px;">Limpiar</a>
    </form>

    <hr>

    <!-- RESULTADOS -->
    <?php if ($resultado && $resultado->num_rows > 0): ?>

        <?php while ($r = $resultado->fetch_assoc()): ?>
            <div class="card">
                <b><?= htmlspecialchars($r['nombre_alumno']) ?></b><br><br>

                DNI Apoderado: <?= htmlspecialchars($r['dni']) ?><br>
                Apoderado: <?= htmlspecialchars($r['nombre_apoderado']) ?><br>
                Grado: <?= htmlspecialchars($r['grado']) ?><br>
                Año: <?= htmlspecialchars($r['anio']) ?><br><br>

                <a href="constancia.php?id=<?= $r['id'] ?>">🧾 Ver constancia</a>
                &nbsp;|&nbsp;
                <a href="constancia_pdf.php?id=<?= $r['id'] ?>">📄 PDF</a>
            </div>
        <?php endwhile; ?>

    <?php else: ?>

        <p>No se encontraron resultados.</p>

    <?php endif; ?>

    <br>
    <a href="index.php">⬅ Volver al inicio</a>

</div>

<div class="footer">
    Sistema APAFA © <?= date('Y') ?>
</div>

</body>
</html>
