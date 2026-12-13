<?php

# Se incluye la clase que hemos creado en model
include_once "model/Model.php";

# Extends hace qe la clase usuario herede de la clase model
class Usuario extends Model {

    # Aqui creamos el contructor de la clase usuario
    public function __construct() {

        #Guardamos el nombre del fichero
        $this->fichero = "usuarios.json";

        # Aqui llamamos a la funcion leer para poder cargar los usuarios
        $this->leer();
    }

    # Se vuelve a definir la funcion leer para que haga algo difente a la funcion de usuario
    public function leer(): array {

        # Comprobamos si el fichero no existe
        if (!file_exists($this->fichero)) {

            # Si no existe el fichero lanzamos una excepcion
            throw new Exception("No existe el fichero de usuarios");
        }

        # Leemos todo el contenido del fichero JSON
        $contenido = file_get_contents($this->fichero);

        # Convertimos el contenido del JSON en un array y lo guardamos en data
        $this->data = json_decode($contenido, true);

        # Devolvemos el array con los usuarios
        return $this->data;
    }

}

?>