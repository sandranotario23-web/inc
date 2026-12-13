<?php
    session_start();
    $_SESSION['var1'] = "Hola Mundo!";
    echo "Contenido: ".$_SESSION['var1'];
    echo "<a href=\"page2.php\">Siguiente</a>";

?>