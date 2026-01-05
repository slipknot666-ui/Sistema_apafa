<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Matrícula APAFA</title>
    <link rel="stylesheet" href="assets/css/styles.css">

    <style>
        .alumno-box {
            border: 1px solid #ddd;
            padding: 15px;
            margin-top: 15px;
            border-radius: 6px;
            background: #fafafa;
        }

        .alumno-box h3 {
            margin-top: 0;
            font-size: 16px;
        }

        .btn-add {
            margin-top: 15px;
            background: #2ecc71;
            color: white;
            border: none;
            padding: 8px 12px;
            cursor: pointer;
            border-radius: 4px;
        }
    </style>
</head>
<body>

<div class="container">

<h1>Registro de Matrícula APAFA</h1>

<form action="guardar.php" method="POST">

    <!-- =====================
         APODERADO
    ====================== -->
    <label>DNI del Apoderado</label>
    <input type="text" name="dni" maxlength="8" required
           inputmode="numeric"
           oninput="dniInput(this)">
    <small id="dni_counter">0/8</small>

    <label>Nombre del Apoderado</label>
    <input type="text" name="apoderado" required>

    <!-- =====================
         ALUMNOS
    ====================== -->
    <h2>Alumnos</h2>

    <div id="alumnos">

        <!-- ALUMNO 1 -->
        <div class="alumno-box">
            <h3>Alumno 1</h3>

            <label>Nombre del Alumno</label>
            <input type="text" name="alumno[]" required>

            <label>Grado y Sección</label>
            <input type="text" name="grado[]" placeholder="Ej: 3° Primaria - Sección B" required>
        </div>

    </div>

    <button type="button" class="btn-add" onclick="agregarAlumno()">
        ➕ Agregar otro alumno
    </button>

    <!-- =====================
         AÑO
    ====================== -->
    <label style="margin-top:20px;">Año</label>
    <input type="number" name="anio" value="2026" required>

    <button type="submit" style="margin-top:20px;">
        Guardar Matrícula
    </button>

</form>

<hr>

<a href="buscar.php">
    <button type="button">🔍 Buscar / Filtrar Matrículas</button>
</a>

</div>

<div class="footer">
    Sistema APAFA © <?= date('Y') ?>
</div>

<script>
let contadorAlumnos = 1;

function agregarAlumno() {
    contadorAlumnos++;

    const div = document.createElement('div');
    div.className = 'alumno-box';
    div.innerHTML = `
        <h3>Alumno ${contadorAlumnos}</h3>

        <label>Nombre del Alumno</label>
        <input type="text" name="alumno[]" required>

        <label>Grado y Sección</label>
        <input type="text" name="grado[]" placeholder="Ej: 3° Primaria - Sección B" required>
    `;

    document.getElementById('alumnos').appendChild(div);
}

function dniInput(input) {
    input.value = input.value.replace(/\D/g, '');
    document.getElementById('dni_counter').innerText =
        input.value.length + '/8';
}
</script>

</body>
</html>
