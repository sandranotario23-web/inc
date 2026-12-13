<?php
    session_start();
    echo "Contenido: ".$_SESSION['var1'];
    unset ($_SESSION['var1']);
    echo "<a href=\"page2.php\">Siguiente</a>";
?>