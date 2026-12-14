<?php

include_once "model/Model.php";

class Pedido extends Model {

    public function __construct() {
        $this->fichero = "pedidos.csv";
        $this->leer();
    }

    public function leer(): array {

        $this->data = [];

        if (!file_exists($this->fichero)) {
            return [];
        }

        $archivo = fopen($this->fichero, "r");

        if ($archivo === false) {
            throw new Exception("No se puede abrir pedidos.csv");
        }

        while (($fila = fgetcsv($archivo, 0, ",")) !== false) {
            $this->data[] = $fila;
        }

        fclose($archivo);

        return $this->data;
    }

    # Guarda el pedido actual en la sesion
    public function guardarPedidoActual(array $pedido): void {
        $_SESSION["pedido"] = $pedido;
    }

    # Comprueba las ofertas y calcula la factura
    public function comprobarOfertas(array $pedido, array $menu): array {

        $bandejasNigiri = 0;
        $bandejasMaki = 0;

        $cantidadesNigiri = [];
        $cantidadesMaki = [];

        # Calculamos las bandejas de nigiri
        foreach ($menu as $producto) {

            if ($producto[0] == "Nigiri") {

                $cantidad = 0;

                foreach ($pedido as $seleccionado) {
                    if ($seleccionado[0] == "Nigiri" &&
                        $seleccionado[1] == $producto[1]) {
                        $cantidad = $seleccionado[5];
                    }
                }

                $cantidadesNigiri[] = intdiv($cantidad, 2);
            }
        }

        # Calculamos las bandejas de maki
        foreach ($menu as $producto) {

            if ($producto[0] == "Maki") {

                $cantidad = 0;

                foreach ($pedido as $seleccionado) {
                    if ($seleccionado[0] == "Maki" &&
                        $seleccionado[1] == $producto[1]) {
                        $cantidad = $seleccionado[5];
                    }
                }

                $cantidadesMaki[] = intdiv($cantidad, 8);
            }
        }

        # Una bandeja necesita todos los sabores
        if (!empty($cantidadesNigiri)) {
            $bandejasNigiri = min($cantidadesNigiri);
        }

        if (!empty($cantidadesMaki)) {
            $bandejasMaki = min($cantidadesMaki);
        }

        $factura = [];
        $total = 0;

        # Calculamos el importe de cada producto
        foreach ($pedido as $producto) {

            $cantidad = (int) $producto[5];
            $precio = (float) $producto[2];
            $descuento = 0;

            if ($producto[0] == "Nigiri") {
                $descuento = $bandejasNigiri * 2 * $precio * 0.25;
            }

            if ($producto[0] == "Maki") {
                $descuento = $bandejasMaki * 8 * $precio * 0.25;
            }

            $importe = ($cantidad * $precio) - $descuento;

            $factura[] = [
                "nombre" => $producto[1],
                "cantidad" => $cantidad,
                "precio" => $precio,
                "descuento" => $descuento,
                "importe" => $importe
            ];

            $total += $importe;
        }

        $_SESSION["factura"] = $factura;
        $_SESSION["total"] = $total;
        $_SESSION["ofertasComprobadas"] = true;

        return $factura;
    }

    # Calcula el importe de la factura
    public function calcularImporte(array $factura): float {

        $total = 0;

        foreach ($factura as $producto) {
            $total += $producto["importe"];
        }

        return $total;
    }

    # Guarda el pedido en el fichero CSV
    public function guardarPedido(string $username, float $total): void {

        $archivo = fopen($this->fichero, "a");

        if ($archivo === false) {
            throw new Exception("No se puede guardar el pedido");
        }

        fputcsv($archivo, [
            $username,
            date("Y-m-d H:i:s"),
            number_format($total, 2, ".", "")
        ], ",", '"', "");

        fclose($archivo);
    }

    # Guarda la factura y elimina el pedido pendiente
    public function guardarFactura(array $factura): void {

        $_SESSION["factura"] = $factura;

        unset($_SESSION["pedido"]);
        unset($_SESSION["cantidades"]);
        unset($_SESSION["ofertasComprobadas"]);
        unset($_SESSION["total"]);
    }
}
?>
