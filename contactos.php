<?php
$contactos = [
    ["nombre" => "Juan Pérez", "telefono" => "123-456-789", "email" => "juan@email.com", "grupo" => "trabajo"],
    ["nombre" => "María García", "telefono" => "987-654-321", "email" => "maria@email.com", "grupo" => "familia"],
    ["nombre" => "Carlos López", "telefono" => "555-123-456", "email" => "carlos@email.com", "grupo" => "amigos"]
];

// Filtros
$nombreBuscado = strtolower($_POST["buscarNombre"] ?? "");
$grupoSeleccionado = $_POST["grupo"] ?? "";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agenda de Contactos</title>
    <link rel="stylesheet" href="estilos/contactos.css">
</head>
<body>

<h2>Agenda de Contactos</h2>

<form method="POST" class="filtros">
    <input type="text" name="buscarNombre" placeholder="Buscar por nombre">
    <select name="grupo">
        <option value="">Todos los grupos</option>
        <option value="familia">Familia</option>
        <option value="trabajo">Trabajo</option>
        <option value="amigos">Amigos</option>
    </select>
    <button type="submit">Filtrar</button>
</form>

<div class="agenda">
    <?php foreach ($contactos as $contacto): 
        $nombreActual = strtolower($contacto["nombre"]);
        $grupoActual = $contacto["grupo"];

        // Aplicar filtros
        if ($nombreBuscado && !str_contains($nombreActual, $nombreBuscado)) {
            continue;
        }
        if ($grupoSeleccionado && $grupoActual !== $grupoSeleccionado) {
            continue;
        }
    ?>
    <div class="card">
        <h3><?= htmlspecialchars($contacto["nombre"]) ?></h3>
        <p><strong>Teléfono:</strong> <?= htmlspecialchars($contacto["telefono"]) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($contacto["email"]) ?></p>
        <p><strong>Grupo:</strong> <?= htmlspecialchars($contacto["grupo"]) ?></p>
    </div>
    <?php endforeach; ?>
</div>

</body>
</html>
