<?php
    $texto = $_GET["texto"] ?? "texto vacio.";
    $tamanio = $_GET["tamanio"] ?? 1;
    $estilo = $_GET["estilo"] ?? "default";
    $color = $_GET["color"] ?? "red"; 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>actividad 4</title>
    <style>
        div{
            border-width: <?php echo $tamanio ?>px;
            border-color: <?php echo $color ?>;
            border-style: <?php echo $estilo ?>;
        }
    </style>
</head>
<body>
    <div>
        <?php echo $texto; ?>
    </div>
</body>
</html>