<?php
    $titulo = "Inicio";
    $mensaje = "¡Bienvenido/a a mySushi! ";
    $usuario = "Invitado ";
    // Poner en el header

    include("header.php");
    include("nav.php");
?>
<div class="contenido">

<form>
    <label for="usuario">Usuario</label>
    <input type="text" id="usuario" />
    <br /><br />
    <label for="contraseña">Contraseña</label>
    <input type="text" id="contraseña" />
    <br /><br />
    <input type="submit" id="conectar" value="Conectar" />
<!-- Esto se tiene que hacer con un if por que si esta conectado tiene que poner desconectar no esto -->
</form>

</div>
<?php
    include("footer.php");
?>