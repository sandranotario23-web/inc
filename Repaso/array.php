
<?php
    $matriz = array(10, 20, 30);

    echo "<h2>1. Sin true</h2>";

    print_r($matriz);

    echo "<h2>2. Con true</h2>";

    $resultado = print_r($matriz, true);

    echo "<p>El contenido está guardado en la variable:</p>";

    echo $resultado;
?>
