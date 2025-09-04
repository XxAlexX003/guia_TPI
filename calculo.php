<?php
$estudiantes = [
    ["nombre" => "Ana", "matematica" => 85, "ciencias" => 90, "historia" => 78],
    ["nombre" => "Carlos", "matematica" => 92, "ciencias" => 88, "historia" => 95],
    ["nombre" => "María", "matematica" => 76, "ciencias" => 84, "historia" => 89]
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Calificaciones de Estudiantes</title>
    <link rel="stylesheet" href="estilos/calcu.css">
</head>
<body>

<h2>Tabla de Calificaciones</h2>
<table>
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Matemática</th>
            <th>Ciencias</th>
            <th>Historia</th>
            <th>Promedio</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($estudiantes as $estudiante): 
            $notas = [$estudiante["matematica"], $estudiante["ciencias"], $estudiante["historia"]];
            $promedio = array_sum($notas) / count($notas);
        ?>
        <tr>
            <td><?= htmlspecialchars($estudiante["nombre"]) ?></td>
            <td><?= $estudiante["matematica"] ?></td>
            <td><?= $estudiante["ciencias"] ?></td>
            <td><?= $estudiante["historia"] ?></td>
            <td><?= number_format($promedio, 2) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
