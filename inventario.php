<?php
$listaProductos = [];

// Reconstruir productos anteriores desde campo oculto
if (!empty($_POST["productosGuardados"])) {
    $registros = explode("|", $_POST["productosGuardados"]);
    foreach ($registros as $registro) {
        $partes = explode(",", $registro);
        if (count($partes) === 3) {
            $listaProductos[] = [
                "nombre" => $partes[0],
                "precio" => $partes[1],
                "categoria" => $partes[2]
            ];
        }
    }
}

// Eliminar producto si se envió índice
if (isset($_POST["eliminar"])) {
    $indiceEliminar = intval($_POST["eliminar"]);
    if (isset($listaProductos[$indiceEliminar])) {
        unset($listaProductos[$indiceEliminar]);
        $listaProductos = array_values($listaProductos); // Reindexar
    }
}

// Agregar nuevo producto
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["nombre"])) {
    $nombre = $_POST["nombre"] ?? "";
    $precio = $_POST["precio"] ?? "";
    $categoria = $_POST["categoria"] ?? "";

    if ($nombre && is_numeric($precio) && $categoria) {
        $listaProductos[] = [
            "nombre" => $nombre,
            "precio" => floatval($precio),
            "categoria" => $categoria
        ];
    }
}

// Buscar por categoría
$categoriaBuscada = $_POST["buscarCategoria"] ?? "";

// Convertir lista a texto plano para reenviar
$textoProductos = "";
foreach ($listaProductos as $producto) {
    $textoProductos .= implode(",", [
        $producto["nombre"],
        $producto["precio"],
        $producto["categoria"]
    ]) . "|";
}
$textoProductos = rtrim($textoProductos, "|");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Productos</title>
    <link rel="stylesheet" href="inventario.css">
</head>
<body>

<h2>Agregar Producto</h2>
<form method="POST">
    <label>Nombre:</label>
    <input type="text" name="nombre" required><br>

    <label>Precio:</label>
    <input type="number" name="precio" step="0.01" min="0" required><br>

    <label>Categoría:</label>
    <input type="text" name="categoria" required><br><br>

    <input type="hidden" name="productosGuardados" value="<?= htmlspecialchars($textoProductos) ?>">

    <button type="submit">Agregar</button>
</form>

<h2>Buscar por Categoría</h2>
<form method="POST">
    <input type="text" name="buscarCategoria" placeholder="Ej: Electrónica">
    <input type="hidden" name="productosGuardados" value="<?= htmlspecialchars($textoProductos) ?>">
    <button type="submit">Buscar</button>
</form>

<?php if (!empty($listaProductos)): ?>
    <h2>Lista de Productos</h2>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Categoría</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($listaProductos as $i => $producto): 
                if ($categoriaBuscada && strtolower($producto["categoria"]) !== strtolower($categoriaBuscada)) {
                    continue;
                }
            ?>
            <tr>
                <td><?= htmlspecialchars($producto["nombre"]) ?></td>
                <td>$<?= number_format($producto["precio"], 2) ?></td>
                <td><?= htmlspecialchars($producto["categoria"]) ?></td>
                <td>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="productosGuardados" value="<?= htmlspecialchars($textoProductos) ?>">
                        <input type="hidden" name="eliminar" value="<?= $i ?>">
                        <button type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

</body>
</html>
