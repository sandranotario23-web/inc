<?php

class Model {
    # Se utiliza protected para poder acceder desde la clase madre y desde las clases hijas
    protected string $fichero;
    protected array $data = [];

    # Este contructor recibira y guardara la ruta del fichero
    public function __construct(string $fichero) {
        $this->fichero = $fichero;
    }

    # Esta funcion devolvera los datos qe estan almacenados en el array
    public function leer(): array {
        return $this->data;
    }

}

?>