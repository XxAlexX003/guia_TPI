<?php
$resultado = [];

if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST["texto"])) {
    $texto = $_POST["texto"];

    // Limpiar texto y separar palabras
    $textoLimpio = strtolower(preg_replace("/[^\p{L}\p{N}\s]/u", "", $texto));
    $palabras = preg_split("/\s+/", $textoLimpio, -1, PREG_SPLIT_NO_EMPTY);

    // Contar palabras
    $totalPalabras = count($palabras);

    // Contar caracteres
    $totalCaracteres = strlen($texto);

    // Contar frecuencia de palabras
    $frecuencias = array_count_values($palabras);
    arsort($frecuencias);
    $palabraFrecuente = array_key_first($frecuencias);

    // Palabras únicas
    $palabrasUnicas = array_keys($frecuencias);


    // Guardar resultados
    $resultado = [
        "totalPalabras" => $totalPalabras,
        "totalCaracteres" => $totalCaracteres,
        "palabraFrecuente" => $palabraFrecuente,
        "palabrasUnicas" => $palabrasUnicas
    ];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Analizador de Texto</title>
    <link rel="stylesheet" href="texto.css">
</head>
<body>

<h2>Analizador de Texto</h2>
<form method="POST">
    <label>Ingresa tu texto:</label><br>
    <textarea name="texto" rows="6" cols="60" required></textarea><br><br>
    <button type="submit">Analizar</button>
</form>

<?php if (!empty($resultado)): ?>
    <h2>Estadísticas del Texto</h2>
    <ul>
        <li><strong>Total de palabras:</strong> <?= $resultado["totalPalabras"] ?></li>
        <li><strong>Total de caracteres:</strong> <?= $resultado["totalCaracteres"] ?></li>
        <li><strong>Palabra más frecuente:</strong> <?= htmlspecialchars($resultado["palabraFrecuente"]) ?></li>
        <li><strong>Palabras únicas:</strong> <?= implode(", ", array_slice($resultado["palabrasUnicas"], 0, 10)) ?><?= count($resultado["palabrasUnicas"]) > 10 ? "..." : "" ?></li>
    </ul>
<?php endif; ?>

</body>
</html>
