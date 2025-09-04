<?php
// Horarios disponibles por día (arreglo multidimensional)
$reservas = [
    "2025-09-04" => ["09:00" => false, "10:00" => false, "11:00" => false],
    "2025-09-05" => ["09:00" => false, "10:00" => false, "11:00" => false],
    "2025-09-06" => ["09:00" => false, "10:00" => false, "11:00" => false],
];

// Procesar reserva
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fecha = $_POST["fecha"] ?? "";
    $hora = $_POST["hora"] ?? "";

    if (isset($reservas[$fecha][$hora]) && !$reservas[$fecha][$hora]) {
        $reservas[$fecha][$hora] = true; // Marcar como reservado
        $mensaje = "✅ Reserva confirmada para el $fecha a las $hora.";
    } else {
        $mensaje = "❌ Ese horario ya está reservado o no existe.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Reservas</title>
    <link rel="stylesheet" href="reserva.css">
</head>
<body>

<h2>Reservar Horario</h2>
<form method="POST">
    <label>Fecha:</label>
    <select name="fecha" required>
        <?php foreach ($reservas as $dia => $horas): ?>
            <option value="<?= $dia ?>"><?= $dia ?></option>
        <?php endforeach; ?>
    </select><br>

    <label>Hora:</label>
    <select name="hora" required>
        <?php foreach ($reservas[array_keys($reservas)[0]] as $hora => $estado): ?>
            <option value="<?= $hora ?>"><?= $hora ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <button type="submit">Reservar</button>
</form>

<?php if (isset($mensaje)): ?>
    <p><strong><?= $mensaje ?></strong></p>
<?php endif; ?>

<h2>Disponibilidad</h2>
<table>
    <thead>
        <tr>
            <th>Fecha</th>
            <th>Hora</th>
            <th>Estado</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($reservas as $dia => $horas): ?>
            <?php foreach ($horas as $hora => $estado): ?>
                <tr>
                    <td><?= $dia ?></td>
                    <td><?= $hora ?></td>
                    <td><?= $estado ? "Reservado" : "Disponible" ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
