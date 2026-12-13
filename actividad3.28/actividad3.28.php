<?php

function calcularPetalos(int $dado){

    if($dado == 3){
        return 2;
    }

    if($dado == 5){
        return 4;
    }

    return 0;

}


$body = "";


if(!isset($_GET["petalos"])){

    $body = '
    <form method="get">
        <label for="petalos">¿Cuántos pétalos hay alrededor de la rosa?</label>
        <input type="number" name="petalos" min="0" max="20">
        <button type="submit">Comprobar</button>
    </form>
    ';


}else{
    $dados = array();
    // Lanzamos los 5 dados
    for($i = 0; $i < 5; $i++){

        $dado = rand(1,6);

        $dados[] = $dado;

    }



    $totalPetalos = 0;


    // Calculamos los pétalos de cada dado
    foreach($dados as $dado){

        $totalPetalos += calcularPetalos($dado);

    }



    $body .= "<h2>Dados obtenidos:</h2>";


    // Mostramos las imágenes de los dados
    foreach($dados as $dado){

        $body .= '<img src="dado'.$dado.'.png" width="80">';

    }



    $respuesta = $_GET["petalos"];


    $body .= "<br><br>";


    if($respuesta == $totalPetalos){

        $body .= "<h3>¡Correcto! Has acertado.</h3>";

    }else{

        $body .= "<h3>Incorrecto. La respuesta era ".$totalPetalos.".</h3>";

    }


}


?>


<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <title>Pétalos alrededor de la rosa</title>

</head>


<body>


<?php echo $body; ?>


</body>


</html>