<?php 
    session_start();
    echo "Contenido: ".$_SESSION['var1'];
    session_destroy();
?>