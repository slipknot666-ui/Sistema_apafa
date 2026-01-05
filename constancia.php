<?php
include "db.php";

/* =========================
   VALIDAR ID
========================= */
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    die("Constancia no válida.");
}

/* =========================
   OBTENER DATOS
========================= */
$resultado = $conexion->query(
    "SELECT * FROM matriculas WHERE id = $id LIMIT 1"
);

if (!$resultado || $resultado->num_rows == 0) {
    die("Registro no encontrado.");
}

$r = $resultado->fetch_assoc();

/* =========================
   FECHA EN ESPAÑOL
========================= */
setlocale(LC_TIME, 'es_ES.UTF-8', 'spanish');
$fecha = strftime("%d de %B del %Y");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Constancia de No Adeudo</title>

<style>
/* =========================
   ESTILO SOLO DOCUMENTO
========================= */
body {
    background: white;
    font-family: "Times New Roman", serif;
    font-size: 14px;
    color: #000;
}

.documento {
    width: 800px;
    margin: auto;
    padding: 40px 60px;
    position: relative;
}


/* ENCABEZADO */
.encabezado {
    text-align: center;
    margin-bottom: 30px;
}

.encabezado h3 {
    font-size: 14px;
    font-weight: bold;
    margin-bottom: 5px;
}

.encabezado p {
    font-size: 13px;
    margin: 2px 0;
}

/* LOGOS */
.logo {
    position: absolute;
    top: 40px;
    width: 90px;
}

.logo-izq {
    left: 60px;
}

.logo-der {
    right: 60px;
}


/* TITULO */
.titulo {
    text-align: center;
    font-weight: bold;
    font-size: 18px;
    margin: 40px 0 30px;
}

/* TEXTO */
.texto {
    text-align: justify;
    line-height: 1.8;
}

/* FIRMA */
.firma {
    margin-top: 80px;
    text-align: center;
}

.firma-linea {
    margin-top: 60px;
    border-top: 1px solid #000;
    width: 300px;
    margin-left: auto;
    margin-right: auto;
    padding-top: 5px;
    font-weight: bold;
}

/* PIE */
.pie {
    margin-top: 80px;
    font-size: 12px;
    text-align: center;
}

/* IMPRESIÓN */
@media print {
    .no-print {
        display: none;
    }
}
</style>

</head>
<body>

<div class="documento">

<div class="encabezado">

    <!-- LOGO IZQUIERDO -->
    <img src="assets/img/logo.png" class="logo logo-izq" alt="Logo Colegio">

    <!-- LOGO DERECHO -->
    <img src="assets/img/apafa.png" class="logo logo-der" alt="Logo APAFA">

    <h3>ASOCIACIÓN DE PADRES DE FAMILIA – APAFA</h3>
    <p>INSTITUCIÓN EDUCATIVA “JUAN JIMÉNEZ PIMENTEL”</p>
    <p>Inicial – Primaria – Secundaria y Educación Básica Alternativa</p>
    <p>Resolución N.º 1654 – UGEL SAN MARTÍN</p>
    <br>
    <p><b>“AÑO DE LA RECUPERACIÓN Y CONSOLIDACIÓN DE LA ECONOMÍA PERUANA”</b></p>
</div>



    <!-- TITULO -->
    <div class="titulo">
        CONSTANCIA DE NO ADEUDO
    </div>

    <!-- TEXTO -->
<div class="texto">
    El presidente de la asociación de padres familia (APAFA) de la institución JUAN
    JIMENEZ PIMENTEL, Sr. Juan Manuel Berrospi Vela. Hace constar que el Sr(a).
    <b><?= htmlspecialchars($r['nombre_apoderado']) ?></b> con DNI N°
    <b><?= htmlspecialchars($r['dni']) ?></b> es asociado en nuestra Institución
    Educativa del alumno(a)
    <b><?= htmlspecialchars($r['nombre_alumno']) ?></b>
    con DNI N° __________________ que culminó el nivel
    <b><?= htmlspecialchars($r['grado']) ?></b>, en nuestra Institución Educativa
    y al mismo tiempo precisar que el asociado no mantiene deuda de cuotas de
    matrícula y multas
    <b><?= htmlspecialchars($r['anio']) ?></b>.
    <br><br>
    Se expide para fines pertinentes.
</div>


    <!-- FECHA -->
    <div style="margin-top:40px; text-align:right;">
        Tarapoto, <?= $fecha ?>
    </div>

    <!-- FIRMA -->
    <div class="firma">
        <div class="firma-linea">
            JUAN MANUEL BERROSPI VELA<br>
            PRESIDENTE APAFA
        </div>
    </div>

    <!-- PIE -->
    <div class="pie">
        Jr. Orellana N.º S/N (C-3 – Instalaciones de la I.E. JJP)<br>
        Tel. 991180354 – Tarapoto
    </div>

    <!-- BOTONES -->
    <div class="no-print" style="text-align:center; margin-top:30px;">
        <button onclick="window.print()">🖨 Imprimir</button>
        <br><br>
        <a href="index.php">⬅ Volver</a>
    </div>

</div>

</body>
</html>
