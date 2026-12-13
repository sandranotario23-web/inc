<?php
    $distancias = array(
        "Barcelona" => array("Barcelona" => 0, "Coruña" => 1188, "Madrid" => 621,"Sevilla" => 1046),
        "Coruña" => array("Barcelona" => 1188, "Coruña" => 0, "Madrid" => 609, "Sevilla" => 947),
        "Madrid" => array("Barcelona" => 621, "Coruña" => 609, "Madrid" => 0, "Sevilla" => 538),
        "Sevilla" => array("Barcelona" => 1046, "Coruña" => 947, "Madrid" => 538, "Sevilla" => 0)
    );

    $body = "";

    if (empty($_GET["origen"]) || empty($_GET["destino"])) {

        $body = '
        <form method="get">

            <label for="origen">Ciudad origen:</label>

            <select name="origen">

                <option value="Barcelona">Barcelona</option>
                <option value="Coruña">Coruña</option>
                <option value="Madrid">Madrid</option>
                <option value="Sevilla">Sevilla</option>

            </select>

            <br><br>

            <label for="destino">Ciudad destino:</label>

            <select name="destino">

                <option value="Barcelona">Barcelona</option>
                <option value="Coruña">Coruña</option>
                <option value="Madrid">Madrid</option>
                <option value="Sevilla">Sevilla</option>

            </select>

            <br><br>

            <button type="submit">Enviar</button>

        </form>';

    } else {

        $origen = $_GET["origen"];
        $destino = $_GET["destino"];

        $body = "La distancia entre ". $origen. " y ". $destino. " es ". $distancias[$origen][$destino]. " km";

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