<?php

# Comprobamos si existe un mensaje de error
if (!isset($errorInfo)) {
    $errorInfo = "Se ha producido un error";
}

# Guardamos el titulo de la pagina
$titulo = "Error";

# Incluimos la cabecera
include("templates/header.php");

# Incluimos el menu de navegacion
include("templates/nav.php");

?>

<div class="contenido">

    <h2>Ha ocurrido un error</h2>

    <p>
        <?php echo $errorInfo; ?>
    </p>

    <a href="index.php">Volver al inicio</a>

</div>

<?php

# Incluimos el pie de pagina
include("templates/footer.php");

?>
