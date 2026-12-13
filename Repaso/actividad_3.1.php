<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Actividad 3.1</title>
</head>
<body>
    
    <?php 
        $body = "";
        $tabla = "";
        $nombre = $_GET["nombre"] ?? "";
        $apellidos = $_GET["apellidos"] ?? "";
        $direccion = $_GET["direccion"] ?? "";
        $telefono = $_GET["telefono"] ?? "";
        if (isset($_GET["nombre"]) && isset($_GET["apellidos"]) && isset($_GET["telefono"]) && isset($_GET["direccion"])) {
            $tabla .= 
                    '<table border="1">
                        <tr>
                            <td>Nombre</td>
                            <td>'. $nombre.'</td>
                        </tr>
                        <tr>
                            <td>Apellidos</td>
                            <td>'.  $apellidos .'</td>
                        </tr>
                        <tr>
                            <td>Direccion</td>
                            <td>'. $direccion .'</td>
                        </tr>
                        <tr>
                            <td>Telefono</td>
                            <td>'. $telefono .'</td>    
                        </tr>
                    </table>';
                    
            echo $tabla;
        } else {
            $body .= '<form method="get">
                        <label for="nombre">Nombre: </label>
                        <input type="text" id="nombre" name="nombre"/><br /><br />
                        <label for="apellidos">Apellidos: </label>
                        <input type="text" id="apellidos" name="apellidos"/><br /><br />
                        <label for="direccion">direccion: </label>
                        <input type="text" id="direccion" name="direccion"/><br /><br />
                        <label for="telefono">telefono: </label>
                        <input type="number" id="telefono" name="telefono"/><br /><br />
                        <button type="submit">Enviar</button>
                    </form>';
            echo $body;
        }
        
        
    ?>

</body>
</html>