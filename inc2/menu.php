<?php 
$menu = [];

$fichero = fopen("menu.csv", "r");

while (($fila = fgetcsv($fichero, 0, "\t", '"', "")) !== false) {
    $menu[] = $fila;
}

fclose($fichero);
$body = "";

$body = '<table border="1">';

foreach ($menu as $fila) {
    $body .= "<tr>";

    foreach ($fila as $dato) {
        $body .= "<td>";
        $body .= $dato;
        $body .= "</td>";
    }

    $body .= "</tr>";
}

$body .= "</table>";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
</head>
<body>
    <?= $body ?>
</body>
</html>