<?php
    $body = " ";
    $titulo = "ejercicio 1 ";


    if (empty($_GET["numeroEntero"]) or empty($_GET["operacion"])) {
        $body = '
                <form action="actividad3.7.php" method="get">
                    <label for="numeroEntero">Dime un número entero </label>
                    <input type="number" name="numeroEntero" id="numeroEntero" />
                    <br /><br />
                    <label for="operacion">Que operación quieres hacer: </label>
                    <select name="operacion" id="operacion">
                        <option value="opuesto">Opuesto</option>
                        <option value="inverso">Inverso</option>
                        <option value="cuadrado">Cuadrado</option>
                        <option value="raizCuadrada">Raíz cuadrada</option>
                        <option value="sumatorio">Sumatorio</option>
                        <option value="factorial">Factorial</option>
                    </select><br /><br />
                    <button type="submit">Enviar</button>
                </form>';
    } else {
        $body = "<table border='1'>";
           foreach ($_GET as $clave => $valor) {
                $body .= "
                    <tr>
                        <td>$clave</td>
                        <td>$valor</td>
                    </tr>
                ";
            }

        $body .= "</table>";
    }
?>
<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title><?php echo $titulo  ?></title>
    </head>
    <body>
        <?php echo $body ?>
    </body>
    </html>