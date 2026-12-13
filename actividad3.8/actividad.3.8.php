<?php
    $suerte = $_GET["nombre"] ?? "";
    $numeroUsuario = $_GET["numero"] ?? "";

    $body = '<form action="" method="get">
        <label for="nombre">Dime tu nombre: </label>
        <input type="text" name="nombre" id="nombre"><br />

        <label for="numero">Di el número de tirada que crees que va a salir: </label>
        <input type="number" name="numero" id="numero" min="2" max="12"><br />

        <input type="submit" value="Enviar">
    </form>';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dado</title>
</head>

<body>

<?php

    if (empty($_GET["nombre"]) || empty($_GET["numero"])) {
        echo $body;    
        
    } else {
        echo "<h3>Suerte, $suerte</h3>";
        echo "Jugada: $numeroUsuario";
    }

?>

</body>
</html>