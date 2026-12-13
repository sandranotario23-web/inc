<?php
    $ciudades = ["Barcelona", "Coruña", "Madrid", "Sevilla"];

    $distancias = array(
        array(0,1188,621,1046),
        array(1188,0,609,947),
        array(621,609,0,538),
        array(1046,947,538,0)
    );

    $body = "";

    if (empty($_GET["origen"]) || empty($_GET["destino"])) {

        $body = '
        <form method="get">

            <label for="origen">Ciudad origen:</label>

            <select name="origen">
                <option value="1">Barcelona</option>
                <option value="2">Coruña</option>
                <option value="3">Madrid</option>
                <option value="4">Sevilla</option>
            </select>

            <br><br>

            <label for="destino">Ciudad destino:</label>

            <select name="destino">
                <option value="1">Barcelona</option>
                <option value="2">Coruña</option>
                <option value="3">Madrid</option>
                <option value="4">Sevilla</option>
            </select>

            <br><br>

            <button type="submit">Enviar</button>

        </form>';

    } else {

        $origen = $_GET["origen"];
        $destino = $_GET["destino"];

        $body = "La distancia entre ". $ciudades[$origen]. " y ". $ciudades[$destino]. " es ". $distancias[$origen][$destino]. " km";
    }

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Actividad 3.12</title>
</head>
<body>

<?php echo $body; ?>

</body>
</html>