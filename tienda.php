<?php
$compras = [
    ["producto" => "Arroz", "precio" => 2.50, "cantidad" => 3],
    ["producto" => "Leche", "precio" => 1.20, "cantidad" => 2],
    ["producto" => "Pan", "precio" => 0.80, "cantidad" => 5],
    ["producto" => "Huevos", "precio" => 3.00, "cantidad" => 1]
];

$total = 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Compras</title>
    <link rel="stylesheet" href="estilos/tienda.css">
</head>
<body>

<h2>Lista de Compras</h2>
<table>
    <thead>
        <tr>
            <th>Producto</th>
            <th>Precio (USD)</th>
            <th>Cantidad</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($compras as $item): 
            $subtotal = $item["precio"] * $item["cantidad"];
            $total += $subtotal;
        ?>
        <tr>
            <td><?= htmlspecialchars($item["producto"]) ?></td>
            <td>$<?= number_format($item["precio"], 2) ?></td>
            <td><?= $item["cantidad"] ?></td>
            <td>$<?= number_format($subtotal, 2) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3"><strong>Total a pagar:</strong></td>
            <td><strong>$<?= number_format($total, 2) ?></strong></td>
        </tr>
    </tfoot>
</table>

</body>
</html>
