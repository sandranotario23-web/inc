<?= 
    $numero1 = $_GET['numero1'];
    $numero2 = $_GET['numero2'];
    $operacion = $_GET['operacion'];
    if ($operacion == "suma"){
        $resultado = $numero1 + $numero2;
    } else if ($operacion == "resta"){
         $resultado = $numero1 - $numero2;
    } else if ($operacion == "multiplicacion"){
        $resultado = $numero1 * $numero2;
    } else if ($operacion == "division"){
        $resultado = $numero1 / $numero2;
    } else if($operacion == "modulo"){
        $resultado = $numero1 % $numero2;
    } else{
        echo "Haz algooooo";
    }
   
    echo "Resultado: ".$resultado;
?>

