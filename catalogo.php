<?php
$productos = [
    ["id" => 1, "nombre" => "Laptop", "precio" => 800, "categoria" => "tecnologia", "imagen" => "laptop.jpg"],
    ["id" => 2, "nombre" => "Smartphone", "precio" => 400, "categoria" => "tecnologia", "imagen" => "phone.jpg"],
    ["id" => 3, "nombre" => "Camiseta", "precio" => 25, "categoria" => "ropa", "imagen" => "shirt.jpg"],
    ["id" => 4, "nombre" => "Zapatos", "precio" => 60, "categoria" => "ropa", "imagen" => "shoes.jpg"]
];

// Filtrar por categoría si se envió
$categoriaSeleccionada = $_POST["categoria"] ?? "";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de Productos</title>
    <link rel="stylesheet" href="estilos/cata.css">
</head>
<body>

<h2>Catálogo de Productos</h2>

<form method="POST" class="filtros">
    <button type="submit" name="categoria" value="">Todos</button>
    <button type="submit" name="categoria" value="tecnologia">Tecnología</button>
    <button type="submit" name="categoria" value="ropa">Ropa</button>
</form>

<div class="catalogo">
    <?php foreach ($productos as $producto): 
        if ($categoriaSeleccionada && $producto["categoria"] !== $categoriaSeleccionada) {
            continue;
        }
    ?>
    <div class="card">
        <img src="<?= htmlspecialchars($producto["imagen"]) ?>" alt="<?= htmlspecialchars($producto["nombre"]) ?>">
        <h3><?= htmlspecialchars($producto["nombre"]) ?></h3>
        <p><strong>Precio:</strong> $<?= number_format($producto["precio"], 2) ?></p>
        <p><strong>Categoría:</strong> <?= htmlspecialchars($producto["categoria"]) ?></p>
    </div>
    <?php endforeach; ?>
</div>

</body>
</html>
