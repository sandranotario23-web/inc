<?php

# Guardamos el titulo de la pagina
$titulo = "Generar Pedido";

# Comprobamos las variables
$productos = $productos ?? [];
$cantidades = $cantidades ?? [];
$statusMsg = $statusMsg ?? '';

# Incluimos la cabecera y el menu
include("templates/header.php");
include("templates/nav.php");

# Creamos un array con las categorias
$categorias = [
    "Nigiri" => "Nigiri",
    "Maki" => "Maki",
    "Temaki" => "Temaki",
    "Sashimi" => "Sashimi",
    "Otros platos" => "Otros",
    "Bebidas" => "Bebida"
];

$indice = 0;

?>

<div class="contenido">

    <h1>Generar pedido</h1>

    <form action="index.php" method="post">

        <?php foreach ($categorias as $categoria) { ?>

            <h2><?php echo $categoria; ?></h2>

            <table>

                <tr>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Imagen</th>
                    <th>Alérgenos</th>
                    <th>Cantidad</th>
                </tr>

                <?php foreach ($productos as $producto) { ?>

                    <?php if ($producto[0] == $categoria) { ?>

                        <tr>

                            <td><?php echo $producto[1]; ?></td>

                            <td><?php echo $producto[2]; ?> €</td>

                            <td>
                                <img src="img/<?php echo $producto[3]; ?>"
                                     alt="<?php echo $producto[1]; ?>"
                                     width="70">
                            </td>

                            <td><?php echo $producto[4] ?? ''; ?></td>

                            <td>
                                <input type="number"
                                       name="cantidad[<?php echo $indice; ?>]"
                                       value="<?php echo $cantidades[$indice] ?? 0; ?>"
                                       min="0"
                                       max="24">
                            </td>

                        </tr>

                        <?php $indice++; ?>

                    <?php } ?>

                <?php } ?>

            </table>

        <?php } ?>

        <br>

        <!-- Boton para preparar el pedido -->
        <button type="submit" name="action" value="prepararPedido">
            Preparar pedido
        </button>

        <!-- Si el pedido esta preparado mostramos el boton para finalizar -->
        <?php if (!empty($_SESSION['pedido']) && !empty($_SESSION['factura'])) { ?>

            <button type="submit" name="action" value="finalizarPedido">
                Finalizar pedido
            </button>

        <?php } ?>

    </form>

    <?php if (!empty($statusMsg)) {
        echo $statusMsg;
    } ?>

    <!-- Mostramos el importe del pedido -->
    <?php if (isset($_SESSION['total'])) { ?>

        <h3>Importe actual:
            <?php echo number_format($_SESSION['total'], 2, ',', '.'); ?> €
        </h3>

    <?php } ?>

</div>

<?php

# Incluimos el pie de pagina
include("templates/footer.php");

?>

