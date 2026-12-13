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

            # Si no existe el fichero ponemos una excepcion
            throw new Exception("No existe el fichero de usuarios");
        }

        # Leemos todo el contenido del fichero JSON
        $contenido = file_get_contents($this->fichero);

        # Convertimos el contenido del JSON en un array y lo guardamos en data
        $this->data = json_decode($contenido, true);

        # Devolvemos el array con los usuarios
        return $this->data;
    }

    # Esta funcion sirve para buscar un usuario por su nombre de usuario
    public function buscarUsuario(string $username): array {

        # Creamos un array vacio
        $ret = [];

        # Recorremos todos los usuarios
        foreach ($this->data as $usuario) {

            # Comprobamos si el nombre del usuario coincide
            if ($usuario["username"] == $username) {

                # Guardamos los datos del usuario
                $ret = $usuario;

                # Salimos del bucle
                break;
            }
        }

        # Devolvemos los datos encontrados
        return $ret;
    }

    # Esta funcion comprueba los datos del usuario
    public function comprobarDatosUsuario(string $username, string $password): array {

        # Buscamos al usuario por su nombre de usuario
        $usuario = $this->buscarUsuario($username);

        # Comprobamos si existe el usuario y si la contraseña coincide
        if (!empty($usuario) && $usuario["password"] == $password) {

            # Si los datos son correctos devolvemos el usuario
            return $usuario;
        }

        # Si los datos son incorrectos devolvemos un array vacio
        return [];
    }

    # Esta funcion comprueba si los datos del usuario son correctos
    public function validarDatosUsuario(array $datos): bool {

        # Comprobamos que el telefono tenga 9 cifras y sea correcto
        if (!preg_match("/^[679][0-9]{8}$/", $datos["telefono"])) {
            throw new Exception("El telefono no es correcto");
        }

        # Comprobamos que el correo tenga un formato correcto
        if (!preg_match("/^[a-zA-Z0-9._]+@[a-zA-Z0-9._]+\.[a-zA-Z0-9._]+$/", $datos["correo"])) {
            throw new Exception("El correo no es correcto");
        }

        # Si las dos comprobaciones son correctas devolvemos true
        return true;
    }

    # Esta funcion guarda los usuarios en el fichero JSON
    public function guardarUsuarios(): void {

        # Cogeremso el array que tenemos de usuarios para convertirlo en JSON
        $contenido = json_encode($this->data);

        # Guardamos los datos en el fichero
        file_put_contents($this->fichero, $contenido);
    }

    # Esta funcion sirve para poder crear o modificar un usuario
    public function crearActualizarUsuario(array $datos): void {

        # Comprobamos que los datos del usuario sean correctos
        $this->validarDatosUsuario($datos);

        # Recorremos todos los usuarios que tenemos guardados
        foreach ($this->data as $indice => $usuario) {

            # Comprobamos si el usuario ya existe
            if ($usuario["username"] == $datos["username"]) {

                # Mantenemos el nombre de usuario que ya tenia
                $datos["username"] = $usuario["username"];

                # Sustituimos los datos antiguos por los nuevos
                $this->data[$indice] = $datos;

                # Guardamos los cambios en el JSON
                $this->guardarUsuarios();

                # Terminamos la funcion
                return;
            }
        }

        # Si el usuario no existe lo añadimos al array
        $this->data[] = $datos;

        # Guardamos el nuevo usuario en el JSON
        $this->guardarUsuarios();
    }
}

?>