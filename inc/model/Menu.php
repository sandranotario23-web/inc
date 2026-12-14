<?php

# Se incluye la clase que hemos creado en model Model
include_once "model/Model.php";

# Extends hace qe la clase menu herede de la clase model
class Menu extends Model {

    # Aqui creamos el contructor de la clase menu
    public function __construct() {

        # Guardamos el nombre del fichero
        $this->fichero = "menu.csv";

        # Llamamos a la funcion leer para poder cargar los platos
        $this->leer();
    }

    
    # Esta funcion lee los productos del menu
    public function leer(): array {

        # Vaciamos el array antes de leer
        $this->data = [];

        # Comprobamos si el fichero existe
        if (!file_exists($this->fichero)) {
            throw new Exception("No existe el fichero del menu");
        }

        # Abrimos el fichero en modo lectura
        $archivo = fopen($this->fichero, "r");

        # Recorremos las filas del CSV
        while (($fila = fgetcsv($archivo, 0, "\t", '"', "")) !== false) {

            # Guardamos los datos de cada plato
            $this->data[] = $fila;
        }

        # Cerramos el fichero
        fclose($archivo);

        # Devolvemos todos los platos
        return $this->data;
    }


    # Esta funcion sirve para obtener los productos de un tipo
    public function obtenerProductos(string $tipo): array {

        # Creamos un array vacio
        $ret = [];

        # Recorremos todos los productos del menu
        foreach ($this->data as $producto) {

            # Comprobamos si el tipo coincide con el que buscamos
            if ($producto[0] == $tipo) {

                # Guardamos el producto en el array
                $ret[] = $producto;
            }
        }

        # Devolvemos los productos encontrados
        return $ret;
    }

    # Esta funcion sirve para añadir un producto al menu
    public function anadirProducto(array $producto): void {

        # Añadimos el producto al array del menu
        $this->data[] = $producto;

    }

    # Esta funcion sirve para modificar un producto del menu
    public function modificarProducto(int $indice, array $producto): void {

        # Comprobamos que el producto exista
        if (isset($this->data[$indice])) {

            # Sustituimos los datos antiguos por los nuevos
            $this->data[$indice] = $producto;
        }
    }

    # Esta funcion sirve para eliminar un producto del menu
    public function eliminarProducto(int $indice): void {

        # Comprobamos que el producto exista
        if (isset($this->data[$indice])) {

            # Eliminamos el producto del array
            unset($this->data[$indice]);

        }
    }

    # Esta funcion guarda los productos en el fichero CSV
    public function guardarMenu(): void {

        # Abrimos el fichero en modo escritura
        $archivo = fopen($this->fichero, "w");

        # Recorremos todos los productos del menu
        foreach ($this->data as $producto) {

            # Escribimos cada producto en el fichero
            fputcsv($archivo, $producto, "\t", '"', "");
        }

        # Cerramos el fichero
        fclose($archivo);
    }


    # Esta funcion guarda todos los productos del menu
    public function guardarProductos(array $productos): void {

        # Comprobamos que todos los productos esten completos
        foreach ($productos as $producto) {

            if (
                count($producto) != 5 ||
                empty($producto[0]) ||
                empty($producto[1]) ||
                !isset($producto[2]) ||
                !is_numeric($producto[2])
            ) {
                throw new Exception("Faltan datos de algun producto");
            }
        }

        # Guardamos los productos
        $this->data = $productos;

        $this->guardarMenu();
    }

}

?>