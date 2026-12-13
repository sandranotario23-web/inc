<?php  
    $body = '';
    if (isset($_GET["opcion"])){
        $nombre = $_GET["nombre"];
        if (file_exists($nombre)){
            $opcion = $_GET["opcion"];
            if ($opcion == "leer"){
                $archivo = fopen($nombre, "r");
                $body .= '<table border="1">';
                while ($fila = fgetcsv($archivo, 0, ";", '"', "\\")){
                    $body .= "<tr>";
                    foreach($fila as $dato){
                        $body .= '<td>'. $dato .'</td>';
                    };
                    $body .= '</tr>';
                };
                $body .= '</table>';
                fclose($archivo);
            }elseif ($opcion == "titulo"){
                $archivo = fopen($nombre, "r");
                $body .= '<table border="1">';
                while ($fila = fgetcsv($archivo, 0, ";", '"', "\\")){
                    $body .= "<tr>";
                    foreach($fila as $dato){
                        $body .= '<td>'. $dato .'</td>';
                    };
                    $body .= '</tr>';
                };
                $body .= '</table>';
                fclose($archivo);

                $archivo = fopen($nombre, "r");
                $fila = fgetcsv($archivo, 0, ";", '"', "\\");
                $body .= '<form method="post">';

                for ($contador = 0; $contador<count($fila); $contador++){
                    $body .= '<form method="get">
                                <label for="titulo">Dime el titulo de la columna'. ($contador + 1).': </label>
                                <input type="text" name="titulo" id="titulo" /><br /><br />';
                }

                $body .= '<button type="submit">Guardar</button>';
                $body .= '</form>';
                
                fclose($archivo);
            }
        
        }else{
            $body = 'No existe este archivo';
        }
 
    }else{
        $body = '<form method="get">
                    <label for="nombre">Dime que nombre de archivo csv quieres: </label>
                    <input type="text" name="nombre" id="nombre" /><br /><br />
                    <label for="opcion">Que quieres hacer: </label>
                    <select name="opcion" id="opcion">
                        <option value="leer">Leer</option>
                        <option value="titulos">Poner titulos</option>
                    </select><br /><br />
                    <button type="submit">Enviar</button>
                </form>';
    };
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Actividad 4.2</title>
</head>
<body>
    <?php echo $body ?>
</body>
</html>

