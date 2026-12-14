
<?php

$titulo = "Gestión de Carta";

$productos = $productos ?? [];
$statusMsg = $statusMsg ?? '';

include("templates/header.php");
include("templates/nav.php");

?>

<div class="contenido">

    <h1>Gestión de Carta</h1>

    <form action="index.php" method="post">

        <table>

            <tr>
                <th>Categoría</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Imagen</th>
                <th>Alérgenos</th>
                <th>Eliminar</th>
            </tr>

            <?php foreach ($productos as $indice => $producto) { ?>

                <tr>

                    <td>
                        <select name="menu[<?php echo $indice; ?>][0]">
                            <?php
                            $categorias = [
                                "Nigiri", "Maki", "Temaki",
                                "Sashimi", "Otros", "Bebida"
                            ];

                            foreach ($categorias as $categoria) {
                            ?>
                                <option value="<?php echo $categoria; ?>"
                                    <?php if ($producto[0] == $categoria) echo "selected"; ?>>
                                    <?php echo $categoria; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </td>

                    <td>
                        <input type="text"
                               name="menu[<?php echo $indice; ?>][1]"
                               value="<?php echo htmlspecialchars($producto[1]); ?>">
                    </td>

                    <td>
                        <input type="number" step="0.01"
                               name="menu[<?php echo $indice; ?>][2]"
                               value="<?php echo htmlspecialchars($producto[2]); ?>">
                    </td>

                    <td>
                        <input type="text"
                               name="menu[<?php echo $indice; ?>][3]"
                               value="<?php echo htmlspecialchars($producto[3]); ?>">
                    </td>

                    <td>
                        <input type="text"
                               name="menu[<?php echo $indice; ?>][4]"
                               value="<?php echo htmlspecialchars($producto[4]); ?>">
                    </td>

                    <td>
                        <input type="checkbox"
                               name="eliminar[<?php echo $indice; ?>]"
                               value="1">
                    </td>

                </tr>

            <?php } ?>

        </table>

        <h2>Añadir producto</h2>

        <label>Categoría</label>
        <select name="nuevo[0]">
            <option value="">Seleccionar</option>
            <option value="Nigiri">Nigiri</option>
            <option value="Maki">Maki</option>
            <option value="Temaki">Temaki</option>
            <option value="Sashimi">Sashimi</option>
            <option value="Otros">Otros</option>
            <option value="Bebida">Bebida</option>
        </select>

        <br><br>

        <label>Nombre</label>
        <input type="text" name="nuevo[1]">

        <br><br>

        <label>Precio</label>
        <input type="number" step="0.01" name="nuevo[2]">

        <br><br>

        <label>Imagen</label>
        <input type="text" name="nuevo[3]">

        <br><br>

        <label>Alérgenos</label>
        <input type="text" name="nuevo[4]">

        <br><br>

        <button type="submit" name="action" value="guardarCarta">
            Guardar
        </button>

    </form>

    <?php if (!empty($statusMsg)) { ?>
        <p><?php echo htmlspecialchars($statusMsg); ?></p>
    <?php } ?>

</div>

<?php include("templates/footer.php"); ?>
