<?php
$ventas = [
    "2023" => [
        "Enero" => 12000,
        "Febrero" => 15000,
        "Marzo" => 18000,
        "Abril" => 14000
    ],
    "2024" => [
        "Enero" => 16000,
        "Febrero" => 19000,
        "Marzo" => 22000,
        "Abril" => 20000
    ]
];

// Filtros
$añoSeleccionado = $_POST["año"] ?? "";
$mesSeleccionado = $_POST["mes"] ?? "";
$datosFiltrados = [];

if ($añoSeleccionado && isset($ventas[$añoSeleccionado])) {
    if ($mesSeleccionado && isset($ventas[$añoSeleccionado][$mesSeleccionado])) {
        $datosFiltrados[$mesSeleccionado] = $ventas[$añoSeleccionado][$mesSeleccionado];
    } else {
        $datosFiltrados = $ventas[$añoSeleccionado];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard de Ventas</title>
    <link rel="stylesheet" href="estilos/estadistica.css">
</head>
<body>

<h2>Dashboard de Ventas Mensuales</h2>

<form method="POST" class="filtros">
    <label>Año:</label>
    <select name="año" required>
        <option value="">Selecciona</option>
        <?php foreach ($ventas as $año => $meses): ?>
            <option value="<?= $año ?>" <?= $año === $añoSeleccionado ? "selected" : "" ?>><?= $año ?></option>
        <?php endforeach; ?>
    </select>

    <label>Mes:</label>
    <select name="mes">
        <option value="">Todos</option>
        <?php if ($añoSeleccionado): ?>
            <?php foreach ($ventas[$añoSeleccionado] as $mes => $valor): ?>
                <option value="<?= $mes ?>" <?= $mes === $mesSeleccionado ? "selected" : "" ?>><?= $mes ?></option>
            <?php endforeach; ?>
        <?php endif; ?>
    </select>

    <button type="submit">Filtrar</button>
</form>

<?php if (!empty($datosFiltrados)): ?>
    <div class="grafico">
        <?php
        $maxVenta = max($datosFiltrados);
        foreach ($datosFiltrados as $mes => $valor):
            $altura = ($valor / $maxVenta) * 100;
        ?>
        <div class="barra">
            <div class="valor" style="height: <?= $altura ?>%"><?= $valor ?></div>
            <span><?= $mes ?></span>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

</body>
</html>
