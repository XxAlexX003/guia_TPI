<?php
$listaAlumnos = [];

// Reconstruir alumnos anteriores desde campo oculto
if (!empty($_POST["alumnosGuardados"])) {
    $registros = explode("|", $_POST["alumnosGuardados"]);
    foreach ($registros as $registro) {
        $partes = explode(",", $registro);
        if (count($partes) === 6) {
            $listaAlumnos[] = [
                "nombre" => $partes[0],
                "carnet" => $partes[1],
                "promedio" => $partes[2],
                "notaAlta" => $partes[3],
                "notaBaja" => $partes[4],
                "estado" => $partes[5]
            ];
        }
    }
}

// Procesar nuevo alumno
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["nombre"])) {
    $nombre = $_POST["nombre"];
    $carnet = $_POST["carnet"];
    $notas = [];

    for ($i = 1; $i <= 4; $i++) {
        $nota = $_POST["nota$i"] ?? "";
        if (is_numeric($nota)) {
            $notas[] = floatval($nota);
        }
    }

    if ($nombre && $carnet && count($notas) === 4) {
        $promedio = array_sum($notas) / count($notas);
        $notaAlta = max($notas);
        $notaBaja = min($notas);
        $estado = $promedio >= 6 ? "Aprobado" : "Reprobado";

        $listaAlumnos[] = [
            "nombre" => $nombre,
            "carnet" => $carnet,
            "promedio" => $promedio,
            "notaAlta" => $notaAlta,
            "notaBaja" => $notaBaja,
            "estado" => $estado
        ];
    }
}

// Convertir lista a texto plano para reenviar
$textoAlumnos = "";
foreach ($listaAlumnos as $alumno) {
    $textoAlumnos .= implode(",", [
        $alumno["nombre"],
        $alumno["carnet"],
        $alumno["promedio"],
        $alumno["notaAlta"],
        $alumno["notaBaja"],
        $alumno["estado"]
    ]) . "|";
}
$textoAlumnos = rtrim($textoAlumnos, "|");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Alumnos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Formulario de Alumno</h2>
<form method="POST">
    <label>Nombre:</label>
    <input type="text" name="nombre" required><br>

    <label>Carnet:</label>
    <input type="text" name="carnet" required><br>

    <label>Notas (4 materias):</label><br>
    <input type="number" name="nota1" step="0.01" min="0" max="10" required>
    <input type="number" name="nota2" step="0.01" min="0" max="10" required>
    <input type="number" name="nota3" step="0.01" min="0" max="10" required>
    <input type="number" name="nota4" step="0.01" min="0" max="10" required>
    <br><br>

    <input type="hidden" name="alumnosGuardados" value="<?= htmlspecialchars($textoAlumnos) ?>">

    <button type="submit">Agregar Alumno</button>
</form>

<?php if (!empty($listaAlumnos)): ?>
    <h2>Lista de Alumnos</h2>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Carnet</th>
                <th>Promedio</th>
                <th>Nota Máxima</th>
                <th>Nota Mínima</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($listaAlumnos as $alumno): ?>
            <tr>
                <td><?= htmlspecialchars($alumno["nombre"]) ?></td>
                <td><?= htmlspecialchars($alumno["carnet"]) ?></td>
                <td><?= number_format($alumno["promedio"], 2) ?></td>
                <td><?= $alumno["notaAlta"] ?></td>
                <td><?= $alumno["notaBaja"] ?></td>
                <td><?= $alumno["estado"] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

</body>
</html>
