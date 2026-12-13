<?php
    $numero = $_GET["numero"] ?? "";
    $operacion = $_GET["operacion"] ?? "";
    $titulo = $operacion
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo $titulo  ?></title>
</head>
<body>
    <?php
        if (isset($_GET["numero"])){
            $UNO = 1;
                switch($operacion){
                    case "opuesto": 
                        $resultado = 0;
                        $resultado = $numero / (-$UNO);
                    break;
                    case "inverso":
                        $resultado = ""; 
                        if ($resultado == 0){
                            $resultado = "No existe";
                        }else{
                            $resultado = $UNO / $numero;
                        }
                    break;
                    case "raizCuadrada":
                        $resultado = "";
                        if ($resultado == 0){
                            $resultado = "No existe";
                        }else{
                            $resultado = sqrt($numero);
                        }
                        
                    break;
                    case "sumatorio": 
                        $resultado = 0;
                        if ($numero < 0){
                            $resultado = "No existe";
                        }else{
                            for($i = $UNO; $i <= $numero; $i++){
                            $resultado += $i;
                            }
                        };
                    break;
                    case "cuadrado": 
                        $resultado = 0;
                        $resultado = $numero * $numero;
                    break;
                    case "factorial": 
                        $resultado = 1;
                        if ($numero < 0){
                            $resultado = "No existe";
                        }else{
                            for($i = $UNO; $i <= $numero; $i++){
                            $resultado *= $i;
                            }
                        };
                }
            echo "El resultado de la operación es: ".$resultado;
        }else{
            $body = '<form method="get">
                        <label for="numero">Dime un número: </label>
                        <input type="number" name="numero" id="numero" /><br />
                        <p>Que operacion quieres realizar:</p>
                        <select id="operacion" name="operacion">
                            <option value="opuesto">Opuesto</option>
                            <option value="inverso">Inverso</option>
                            <option value="raizCuadrada">Raiz Cuadrada</option>
                            <option value="cuadrado">Cuadrado</option>
                            <option value="sumatorio">Sumatorio</option>
                            <option value="factorial">Factorial</option>
                        </select>
                        <button type="submit">Enviar</button>
                    </form>';
            echo $body;
        };
    ?>
    

</body>
</html>