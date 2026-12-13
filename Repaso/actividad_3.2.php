<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Actividad 3.2</title>
</head>
<body>
    <?php
        $operacion = $_GET["operacion"] ?? "";
        $num1 = $_GET["num1"] ?? 0;
        $num2 = $_GET["num2"] ?? 0;

        if (isset($_GET["num1"]) && isset($_GET["num2"]) && isset($_GET["operacion"]) ){
            $resultado = "";

                switch($operacion){

                    case "suma":
                        $resultado = "El resultado de la suma es: " . ($num1 + $num2);
                        break;

                    case "resta":
                        $resultado = "El resultado de la resta es: " . ($num1 - $num2);
                        break;

                    case "multiplicacion":
                        $resultado = "El resultado de la multiplicacion es: " . ($num1 * $num2);
                        break;

                    case "division":
                        $resultado =  "El resultado de la division es: " . ($num1 / $num2);
                        break;

                    case "modulo":
                        $resultado = "El resultado del modulo es: " . ($num1 % $num2);
                        break;
                }
            echo $resultado;
        }else{
            $body = '<form method="get">
                        <label for="num1">Numero 1: </label>
                        <input type="number" name="num1" id="num1" />
                        <label for="num2">Numero 2: </label>
                        <input type="number" name="num2" id="num2" />
                        <select name="operacion" id="operacion"> 
                            <option value="suma">Suma</option>
                            <option value="resta">Resta</option>
                            <option value="multiplicacion">Multiplicacion</option>
                            <option value="division">Division</option>
                            <option value="modulo">Modulo</option>
                        </select>
                        <button type="submit">Enviar</button>
                    </form>';
            echo $body;            
        }
        
    ?>
    
</body>
</html>