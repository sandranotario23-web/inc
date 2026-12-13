
<?php

# Se incluye la clase que hemos creado en model Model
include_once "model/Model.php";

# Extends hace qe la clase pedido herede de la clase model
class Pedido extends Model {

    # Aqui creamos el contructor de la clase pedido
    public function __construct() {

        # Guardamos el nombre del fichero
        $this->fichero = "pedidos.csv";

        # Llamamos a la funcion leer para cargar los pedidos
        $this->leer();
    }

     # Se vuelve a definir la funcion leer para que haga algo difente a la funcion de usuario
    public function leer(): array {

        # Comprobamos si el fichero existe
        if (!file_exists($this->fichero)) {
            return [];
        }

        # Abrimos el fichero en modo lectura
        $archivo = fopen($this->fichero, "r");

        # Recorremos las filas del fichero
        while (($fila = fgetcsv($archivo, 0, ",")) !== false) {

            # Guardamos cada pedido en el array
            $this->data[] = $fila;
        }

        # Cerramos el fichero
        fclose($archivo);

        # Devolvemos todos los pedidos
        return $this->data;
    }

    # Esta funcion guarda el pedido actual en la sesion que hemos creado
    public function guardarPedidoActual(array $pedido): void {

        # Guardamos el pedido en la sesion
        $_SESSION["pedido"] = $pedido;
    }

    # Esta funcion calcula el importe total del pedido
    public function calcularImporte(array $pedido): float {

        # Empezamos el importe en cero
        $total = 0;

        # Recorremos los productos del pedido
        foreach ($pedido as $producto) {

            # Multiplicamos el precio por la cantidad
            $total += $producto[2] * $producto[5];
        }

        # Devolvemos el importe total
        return $total;
    }

    # Esta funcion guarda el pedido finalizado en el CSV
    public function guardarPedido(string $username, float $total): void {

        # Abrimos el fichero en modo añadir
        $archivo = fopen($this->fichero, "a");

        # Guardamos el usuario, la fecha y el importe
        fputcsv($archivo, [
            $username,
            date("Y-m-d H:i:s"),
            $total
        ]);

        # Cerramos el fichero
        fclose($archivo);
    }

    # Esta funcion guarda la factura en la sesion
    public function guardarFactura(array $factura): void {

        # Guardamos la factura en la sesion
        $_SESSION["factura"] = $factura;

        # Eliminamos el pedido pendiente
        unset($_SESSION["pedido"]);
    }

}
