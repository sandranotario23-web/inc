<?php
    $body = " ";
    $titulo = "ejercicio 1 ";


    if (empty($_GET["nombre"]) or empty($_GET["apellido"]) or empty($_GET["telefono"]) or empty($_GET["direccion"]) or empty($_GET["poblacion"]) or empty($_GET["provincia"]) or empty($_GET["fechaNacimiento"]) or empty($_GET["estudios"])) {
        $body = '
                <form method="get">
                    <label for="nombre">Nombre: </label>
                    <input type="text" name="nombre" id="nombre" />
                    <br /><br />
                    <label for="apellido">Apellido: </label>
                    <input type="text" name="apellido" id="apellido" />
                    <br /><br />
                    <label for="telefono">Telefono: </label>
                    <input type="tel" name="telefono" id="telefono" />
                    <br /><br />
                    <label for="direccion">Dirección: </label>
                    <input type="text" name="direccion" id="direccion" />
                    <br /><br />
                    <label for="poblacion">Población: </label>
                    <input type="text" name="poblacion" id="poblacion" />
                    <br /><br />
                    <label for="provincia">Provincia: </label>
                    <input type="text" name="provincia" id="provincia" />
                    <br /><br />
                    <label for="fechaNacimiento">Fecha nacimiento: </label>
                    <input type="text" name="fechaNacimiento" id="fechaNacimiento" />
                    <br /><br />
                    <label for="estudios">Estudios: </label>
                    <select name="estudios" id="estudios">
                        <option value="eso">ESO</option>
                        <option value="bachillerato">Bachillerato</option>
                        <option value="cicloFormativo">Ciclo Formativo</option>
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
