<?php

# Se incluye la clase Model
include_once "model/Model.php";

# La clase Pedido hereda de Model
class Pedido extends Model {

    # Constructor de la clase Pedido
    public function __construct() {

        # Guardamos el nombre del fichero
        $this->fichero = "pedidos.csv";

        # Leemos los pedidos guardados
        $this->leer();
    }

    # Esta funcion lee los pedidos del fichero CSV
    public function leer(): array {

        # Creamos un array vacio
        $this->data = [];

        # Comprobamos si el fichero existe
        if (!file_exists($this->fichero)) {
            return [];
        }

        # Abrimos el fichero en modo lectura
        $archivo = fopen($this->fichero, "r");

        if ($archivo === false) {
            throw new Exception("No se puede abrir pedidos.csv");
        }

        # Recorremos las filas del fichero
        while (($fila = fgetcsv($archivo, 0, ",", '"', "")) !== false) {
            $this->data[] = $fila;
        }

        # Cerramos el fichero
        fclose($archivo);

        # Devolvemos los pedidos
        return $this->data;
    }

    # Guarda el pedido actual en la sesion
    public function guardarPedidoActual(array $pedido): void {

        $_SESSION["pedido"] = $pedido;
    }

    # Calcula el importe de la factura
    public function calcularImporte(array $factura): float {

        $total = 0;

        # Sumamos el importe de cada producto
        foreach ($factura as $producto) {
            $total += $producto["importe"];
        }

        # Devolvemos el total
        return $total;
    }

    # Guarda el pedido en el fichero CSV
    public function guardarPedido(string $username, float $total): void {

        # Abrimos el fichero en modo escritura al final
        $archivo = fopen($this->fichero, "a");

        if ($archivo === false) {
            throw new Exception("No se puede guardar el pedido");
        }

        # Guardamos los datos del pedido
        fputcsv($archivo, [
            $username,
            date("Y-m-d H:i:s"),
            number_format($total, 2, ".", "")
        ], ",", '"', "");

        # Cerramos el fichero
        fclose($archivo);
    }

    # Guarda la factura y elimina el pedido pendiente
    public function guardarFactura(array $factura): void {

        # Guardamos la factura en la sesion
        $_SESSION["factura"] = $factura;

        # Eliminamos los datos del pedido pendiente
        unset($_SESSION["pedido"]);
        unset($_SESSION["cantidades"]);
        unset($_SESSION["total"]);
    }
}

?>
