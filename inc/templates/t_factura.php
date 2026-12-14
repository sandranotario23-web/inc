
<?php

$titulo = "Factura";

$factura = $_SESSION['factura'] ?? [];
$total = $_SESSION['totalFactura'] ?? 0;

# Formatea los importes como un ticket
function formatoTicket(float $importe): string {

    return number_format($importe, 2, ',', '.') . " €";
}

include("templates/header.php");
include("templates/nav.php");

?>

<div class="contenido">

    <h1>Factura del pedido</h1>

    <table>

        <tr>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Precio</th>
            <th>Descuento</th>
            <th>Importe</th>
        </tr>

        <?php foreach ($factura as $producto) { ?>

            <tr>
                <td><?php echo $producto['nombre']; ?></td>
                <td><?php echo $producto['cantidad']; ?></td>
                <td><?php echo formatoTicket($producto['precio']); ?></td>
                <td><?php echo formatoTicket($producto['descuento']); ?></td>
                <td><?php echo formatoTicket($producto['importe']); ?></td>
            </tr>

        <?php } ?>

    </table>

    <h2>Total: <?php echo formatoTicket((float)$total); ?></h2>

    <a href="index.php">Volver al inicio</a>

</div>

<?php include("templates/footer.php"); ?>
