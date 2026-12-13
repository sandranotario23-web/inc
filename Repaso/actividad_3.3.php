<?php
    $unidades1 = $_GET["unidades1"] ?? "";
    $unidades2 = $_GET["unidades2"] ?? "";
    $unidades3 = $_GET["unidades3"] ?? "";

    $articuloA = 5.99;
    $articuloB = 12.49;
    $articuloC = 19.99;

    $IVA = 0.2;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Actividad 3.3 A</title>
</head>
<body>
    <?php 
        if(isset($_GET["unidades1"]) && isset($_GET["unidades2"]) && isset($_GET["unidades3"])){
            $articuloAfinal = $unidades1 * $articuloA;
            $articuloBfinal = $unidades2 * $articuloB;
            $articuloCfinal = $unidades3 * $articuloC;

            $subtotal = $articuloAfinal + $articuloBfinal + $articuloCfinal;
            $TotalIVA = $subtotal * $IVA;
            $Total = $subtotal + $TotalIVA;
            $body = '<table border="1">
                        <tr>
                            <th>Articulo</th>
                            <th>Precio</th>
                            <th>Unidades</th>
                            <th>Subtotal</th>
                        </tr>
                        <tr>
                            <td>Articulo A</td>
                            <td>5.99€</td>
                            <td>'.$unidades1 .'</td>
                            <td>'. number_format($articuloAfinal, 2) .'</td>
                        </tr>
                        <tr>
                            <td>Articulo B</td>
                            <td>12.49€</td>
                            <td>'.$unidades2 .'</td>
                            <td>'. number_format($articuloBfinal, 2) .'</td>
                        </tr>
                        <tr>
                            <td>Articulo C</td>
                            <td>19.99€</td>
                            <td>'.$unidades3 .'</td>
                            <td>'. number_format($articuloCfinal, 2) .'</td>
                        </tr>
                        <tr>
                            <td colspan="2">Subtotal</td>
                            <td colspan="2">'. number_format($subtotal, 2) .'</td>
                        </tr>
                        <tr>
                            <td colspan="2">Total IVA</td>
                            <td colspan="2">'. number_format($TotalIVA, 2) .'</td>
                        </tr>
                        <tr>
                            <td colspan="2">Total</td>
                            <td colspan="2">'. number_format($Total, 2).'</td>
                        </tr>
                    </table>';
            echo $body;
        }else{
            $form = '<form method="get">
                        <label for="unidades1">Dime cuantas unidades quieres del articulo A: </label>
                        <input type="number" name="unidades1" id="unidades1" min="0" required/><br>
                        <label for="unidades2">Dime cuantas unidades quieres del articulo B: </label>
                        <input type="number" name="unidades2" id="unidades2" min="0" required/><br>
                        <label for="unidades3">Dime cuantas unidades quieres del articulo C: </label>
                        <input type="number" name="unidades3" id="unidades3" min="0" required/><br>
                        <button type="submit">Enviar</button><br>
                    </form>';
            echo $form;
        }
    ?>
    
</body>
</html>