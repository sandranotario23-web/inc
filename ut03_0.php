<?php
    $nombre = $_GET['nombre'] ?? 'valor por defecto deseado';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
</head>
<body>
    <div>Hola <?= $nombre ?></div>
</body>
</html>