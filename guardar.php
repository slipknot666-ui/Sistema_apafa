<?php
include "db.php";

/* =========================
   1. RECIBIR DATOS
========================= */

$dni        = trim($_POST['dni'] ?? '');
$apoderado = trim($_POST['apoderado'] ?? '');
$alumno    = trim($_POST['alumno'] ?? '');
$grado     = trim($_POST['grado'] ?? '');
$anio      = trim($_POST['anio'] ?? '');

/* =========================
   2. VALIDACIONES BÁSICAS
========================= */

// DNI: solo números y 8 dígitos
if (!preg_match('/^[0-9]{8}$/', $dni)) {
    echo "<script>
        alert('❌ DNI inválido. Debe tener 8 dígitos.');
        window.location='index.php';
    </script>";
    exit;
}

// Campos obligatorios
if ($apoderado === '' || $alumno === '' || $grado === '' || $anio === '') {
    echo "<script>
        alert('❌ Todos los campos son obligatorios.');
        window.location='index.php';
    </script>";
    exit;
}

/* =========================
   3. VERIFICAR DUPLICADO
========================= */

$check = $conexion->query(
    "SELECT id FROM matriculas WHERE dni='$dni' AND anio='$anio' LIMIT 1"
);

if ($check && $check->num_rows > 0) {
    echo "<script>
        alert('⚠️ Este DNI ya está matriculado en el año $anio.');
        window.location='index.php';
    </script>";
    exit;
}

/* =========================
   4. GUARDAR REGISTRO
========================= */

$sql = "
INSERT INTO matriculas 
(dni, nombre_apoderado, nombre_alumno, grado, anio)
VALUES
('$dni', '$apoderado', '$alumno', '$grado', '$anio')
";

if ($conexion->query($sql)) {
    echo "<script>
        alert('✅ Matrícula registrada correctamente.');
        window.location='index.php';
    </script>";
} else {
    echo "<script>
        alert('❌ Error al guardar la matrícula.');
        window.location='index.php';
    </script>";
}
