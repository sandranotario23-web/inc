
<?php

# Guardamos el titulo de la pagina
$titulo = "Perfil";

# Comprobamos que las variables tengan un valor
$userName = $userName ?? null;
$datosUsuario = $datosUsuario ?? [];
$listaPaises = $listaPaises ?? [];
$statusMsg = $statusMsg ?? '';

# Incluimos la cabecera y el menu de navegacion
include("templates/header.php");
include("templates/nav.php");

?>

<div class="contenido">

    <h1>Datos de la cuenta</h1>

    <form action="index.php" method="post">

        <?php if (empty($userName)) { ?>

            <!-- Si es un usuario nuevo puede escribir su nombre de usuario -->
            <label for="username">Nombre de usuario</label>

            <input type="text" id="username" name="username"
                   value="<?php echo htmlspecialchars($datosUsuario['username'] ?? ''); ?>"
                   required>

        <?php } else { ?>

            <!-- Si ya esta conectado mostramos su nombre de usuario -->
            <label for="username">Nombre de usuario</label>

            <input type="text" id="username"
                   value="<?php echo htmlspecialchars($userName); ?>"
                   readonly>

        <?php } ?>

        <br><br>

        <label for="password">Contraseña</label>

        <input type="text" id="password" name="password"
               value="<?php echo htmlspecialchars($datosUsuario['password'] ?? ''); ?>"
               required>

        <br><br>

        <h1>Datos personales</h1>

        <label for="nombre">Nombre completo</label>

        <input type="text" id="nombre" name="nombre"
               value="<?php echo htmlspecialchars($datosUsuario['nombre'] ?? ''); ?>"
               required>

        <br><br>

        <label for="pais">País</label>

        <select id="pais" name="pais" required>

            <?php foreach ($listaPaises as $pais) { ?>

                <option value="<?php echo htmlspecialchars($pais); ?>"
                    <?php if (($datosUsuario['pais'] ?? '') == $pais) {
                        echo "selected";
                    } ?>>

                    <?php echo htmlspecialchars($pais); ?>

                </option>

            <?php } ?>

        </select>

        <br><br>

        <label for="telefono">Teléfono</label>

        <input type="text" id="telefono" name="telefono"
               value="<?php echo htmlspecialchars($datosUsuario['telefono'] ?? ''); ?>"
               required>

        <br><br>

        <label for="correo">Correo</label>

        <input type="email" id="correo" name="correo"
               value="<?php echo htmlspecialchars($datosUsuario['correo'] ?? ''); ?>"
               required>

        <br><br>

        <button type="submit" name="action" value="guardarPerfil">
            Guardar
        </button>

    </form>

    <?php

    # Mostramos el mensaje si existe
    if (!empty($statusMsg)) {
        echo htmlspecialchars($statusMsg);
    }

    ?>

</div>

<?php

# Incluimos el pie de pagina
include("templates/footer.php");

?>
