<?php

# Guardamos el titulo de la pagina
$titulo = "Inicio";

# Guardamos el mensaje de bienvenida
$mensaje = "¡Bienvenido/a a mySushi!";

# Incluimos la cabecera
include("templates/header.php");

# Incluimos el menu de navegacion
include("templates/nav.php");

?>

<div class="contenido">

    <?php

    # Mostramos el mensaje si existe
    if (!empty($statusMsg)) {
        echo $statusMsg;
    }

    ?>

    <?php if (empty($userName)) { ?>

        <form action="index.php" method="get">

        <label for="usuario">Usuario</label>
        <input type="text" id="usuario" name="user">

        <br><br>

        <label for="contraseña">Contraseña</label>
        <input type="password" id="contraseña" name="pass">

        <br><br>

        <input type="submit" name="action" value="login">

    </form>

    <?php } else { ?>

        <p>Bienvenido/a, <?php echo $userName; ?></p>

        <form action="index.php" method="get">
            <input type="submit" name="action" value="logout">
        </form>

    <?php } ?>

</div>

<?php

# Incluimos el pie de pagina
include("templates/footer.php");

?>