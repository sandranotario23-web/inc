<?php

class Controller {

    private ?string $userName;
    private array $params;

    # Constructor de la clase Controller
    function __construct(?string $nombreUsuario, array $params = []) {

        # Guardamos el usuario que esta conectado
        $this->userName = $nombreUsuario;

        # Guardamos los datos recibidos
        $this->params = $params;
    }

    # Funcion que muestra la pagina principal
    public function main(): void {

        $userName = $this->userName;
        $statusMsg = '';

        include ('templates/t_landing.php');
    }

    # Funcion para iniciar sesion
    public function login(): void {

        $userName = null;
        $statusMsg = '';

        if (!isset($this->params['user']) || !isset($this->params['pass'])) {

            $errorInfo = 'Faltan el usuario o la contraseña';
            include ('templates/t_error.php');

        } else {

            $user = $this->params['user'];
            $pass = $this->params['pass'];

            try {

                # Incluimos el modelo Usuario
                include_once "model/Usuario.php";

                # Creamos el objeto Usuario
                $u = new Usuario();

                # Comprobamos los datos del usuario
                $datosUsuario = $u->comprobarDatosUsuario($user, $pass);

                if (!empty($datosUsuario)) {

                    # Guardamos el usuario en la sesion
                    $_SESSION['user'] = $user;

                    $userName = $user;
                    $statusMsg = "Usuario conectado correctamente";

                } else {

                    $statusMsg = "Usuario o contraseña incorrectos";
                }

            } catch (Throwable $e) {

                $errorInfo = $e->getMessage();
                include ('templates/t_error.php');
                return;
            }

            include ('templates/t_landing.php');
        }
    }

    # Funcion para cerrar sesion
    public function logout(): void {

        # Destruimos la sesion
        session_destroy();

        # Eliminamos los datos de la sesion
        $_SESSION = [];

        $userName = null;
        $statusMsg = "Sesion cerrada";

        include ('templates/t_landing.php');
    }


    # Esta funcion muestra el perfil del usuario
    public function perfil(): void {

        # Creamos un array para guardar los datos
        $datosUsuario = [];

        # Creamos un array para guardar los paises
        $listaPaises = [];

        $userName = $this->userName;
        $statusMsg = '';
        $errorInfo = '';

        try {

            # Incluimos el modelo Usuario
            include_once "model/Usuario.php";

            # Creamos el objeto Usuario
            $u = new Usuario();

            # Si hay un usuario conectado buscamos sus datos
            if (!empty($userName)) {
                $datosUsuario = $u->buscarUsuario($userName);
            }

            # Abrimos el fichero de paises
            $archivo = fopen("paises.csv", "r");

            if ($archivo === false) {
                throw new Exception("No se encuentra el fichero paises.csv");
            }

            # Recorremos los paises del fichero
            while (($fila = fgetcsv($archivo, 0, ",", '"', "")) !== false) {
                $listaPaises[] = $fila[0];
            }

            # Cerramos el fichero
            fclose($archivo);

        } catch (Throwable $e) {

            $errorInfo = $e->getMessage();
            include "templates/t_error.php";
            return;
        }

        # Mostramos la plantilla del perfil
        include "templates/t_perfil.php";
    }

    
    # Esta funcion guarda los datos del perfil
    public function guardarPerfil(): void {

        $userName = $this->userName;
        $statusMsg = '';

        try {

            # Incluimos el modelo Usuario
            include_once "model/Usuario.php";

            # Creamos el objeto Usuario
            $u = new Usuario();

            # Si hay un usuario conectado mantenemos su username
            if (!empty($userName)) {

                $datosUsuario = $u->buscarUsuario($userName);
                $datos['username'] = $userName;

            } else {

                # Si es un usuario nuevo recogemos su username
                if (empty($this->params['username'])) {
                    throw new Exception("Falta el nombre de usuario");
                }

                $datos['username'] = $this->params['username'];
                $datosUsuario = [];
            }

            # Recogemos los datos del formulario
            $datos['password'] = $this->params['password'];
            $datos['nombre'] = $this->params['nombre'];
            $datos['pais'] = $this->params['pais'];
            $datos['telefono'] = $this->params['telefono'];
            $datos['correo'] = $this->params['correo'];

            # Conservamos el avatar y el rol si el usuario ya existe
            if (!empty($datosUsuario)) {

                $datos['avatar'] = $datosUsuario['avatar'];
                $datos['rol'] = $datosUsuario['rol'];

            } else {

                $datos['avatar'] = 'default.png';
                $datos['rol'] = 'cliente';
            }

            # Creamos o actualizamos el usuario
            $u->crearActualizarUsuario($datos);

            # Guardamos el usuario en la sesion
            $_SESSION['user'] = $datos['username'];

            $userName = $datos['username'];
            $datosUsuario = $datos;

            $statusMsg = "Datos guardados correctamente";

        } catch (Throwable $e) {

            $errorInfo = $e->getMessage();
            include "templates/t_error.php";
            return;
        }

        # Mostramos de nuevo el perfil
        $listaPaises = [];

        $archivo = fopen("paises.csv", "r");

        if ($archivo === false) {
            throw new Exception("No se encuentra el fichero paises.csv");
        }

        while (($fila = fgetcsv($archivo, 0, ",", '"', "")) !== false) {
            $listaPaises[] = $fila[0];
        }

        fclose($archivo);

        include "templates/t_perfil.php";
    }

    
    #
    # Muestra los productos para generar un pedido
    public function generarPedido(): void {

        $productos = [];
        $cantidades = $_SESSION['cantidades'] ?? [];

        $userName = $this->userName;
        $statusMsg = '';

        try {

            include_once "model/Menu.php";

            $m = new Menu();

            $productos = array_merge(
                $m->obtenerProductos("Nigiri"),
                $m->obtenerProductos("Maki"),
                $m->obtenerProductos("Temaki"),
                $m->obtenerProductos("Sashimi"),
                $m->obtenerProductos("Otros"),
                $m->obtenerProductos("Bebida")
            );

        } catch (Throwable $e) {

            $errorInfo = $e->getMessage();
            include "templates/t_error.php";
            return;
        }

        include "templates/t_generar_pedido.php";
    }


    # Comprueba las ofertas del pedido
    
    # Prepara el pedido y calcula la factura
    public function prepararPedido(): void {

        $productos = [];
        $pedido = [];
        $cantidades = $this->params['cantidad'] ?? [];

        $userName = $this->userName;
        $statusMsg = '';

        try {

            include_once "model/Menu.php";
            include_once "model/Pedido.php";

            $m = new Menu();
            $p = new Pedido();

            # Obtenemos todos los productos
            $productos = array_merge(
                $m->obtenerProductos("Nigiri"),
                $m->obtenerProductos("Maki"),
                $m->obtenerProductos("Temaki"),
                $m->obtenerProductos("Sashimi"),
                $m->obtenerProductos("Otros"),
                $m->obtenerProductos("Bebida")
            );

            # Recorremos los productos
            foreach ($productos as $indice => $producto) {

                $cantidad = (int) ($cantidades[$indice] ?? 0);

                if ($cantidad < 0) {
                    throw new Exception("Cantidad incorrecta");
                }

                if (
                    in_array($producto[0], ["Nigiri", "Maki", "Temaki", "Sashimi"])
                    && $cantidad > 24
                ) {
                    throw new Exception("Maximo 24 piezas por sabor");
                }

                if (
                    in_array($producto[0], ["Nigiri", "Maki", "Temaki"])
                    && $cantidad % 2 != 0
                ) {
                    throw new Exception("Las cantidades deben ser pares");
                }

                if ($cantidad > 0) {

                    $producto[5] = $cantidad;
                    $pedido[] = $producto;
                }
            }

            if (empty($pedido)) {
                throw new Exception("Selecciona algun producto");
            }

            $_SESSION['cantidades'] = $cantidades;

            $p->guardarPedidoActual($pedido);

            # Calculamos la factura sin descuentos
            $factura = [];
            $total = 0;

            foreach ($pedido as $producto) {

                $importe = $producto[5] * $producto[2];

                $factura[] = [
                    "nombre" => $producto[1],
                    "cantidad" => $producto[5],
                    "precio" => $producto[2],
                    "descuento" => 0,
                    "importe" => $importe
                ];

                $total += $importe;
            }

            $_SESSION['factura'] = $factura;
            $_SESSION['total'] = $total;

            $statusMsg = "Pedido preparado correctamente";

        } catch (Throwable $e) {

            $errorInfo = $e->getMessage();
            include "templates/t_error.php";
            return;
        }

        include "templates/t_generar_pedido.php";
    }



    # Finaliza el pedido y muestra la factura
    public function finalizarPedido(): void {

        $userName = $this->userName;

        try {

            if (empty($userName)) {
                throw new Exception("Debes iniciar sesion");
            }

            if (empty($_SESSION['pedido']) ||
                empty($_SESSION['factura'])) {
                throw new Exception("Primero debes preparar el pedido");
            }

            include_once "model/Usuario.php";
            include_once "model/Pedido.php";

            $u = new Usuario();
            $p = new Pedido();

            # Comprobamos los datos del usuario
            $datosUsuario = $u->buscarUsuario($userName);

            if (
                empty($datosUsuario['nombre']) ||
                empty($datosUsuario['pais']) ||
                empty($datosUsuario['telefono']) ||
                empty($datosUsuario['correo'])
            ) {
                throw new Exception("Completa tus datos de contacto en Perfil");
            }

            # Recuperamos la factura calculada
            $factura = $_SESSION['factura'];

            $total = $p->calcularImporte($factura);

            # Guardamos el pedido
            $p->guardarPedido($userName, $total);

            # Guardamos la factura
            $p->guardarFactura($factura);

            $_SESSION['totalFactura'] = $total;

            $userName = $this->userName;

            include "templates/t_factura.php";

        } catch (Throwable $e) {

            $errorInfo = $e->getMessage();
            include "templates/t_error.php";
        }
    }



    # Muestra la gestion de carta
    public function gestionCarta(): void {

        $userName = $this->userName;
        $statusMsg = '';

        try {

            if (empty($userName)) {
                throw new Exception("Debes iniciar sesion");
            }

            include_once "model/Usuario.php";
            include_once "model/Menu.php";

            $u = new Usuario();
            $m = new Menu();

            # Comprobamos el rol del usuario
            $usuario = $u->buscarUsuario($userName);

            if (($usuario['rol'] ?? '') != "administrador") {
                throw new Exception("No tienes permiso para gestionar la carta");
            }

            $productos = $m->leer();

        } catch (Throwable $e) {

            $errorInfo = $e->getMessage();
            include "templates/t_error.php";
            return;
        }

        include "templates/t_gestion_carta.php";
    }


    # Guarda los cambios de la carta
    public function guardarCarta(): void {

        $userName = $this->userName;
        $statusMsg = '';

        try {

            if (empty($userName)) {
                throw new Exception("Debes iniciar sesion");
            }

            include_once "model/Usuario.php";
            include_once "model/Menu.php";

            $u = new Usuario();
            $m = new Menu();

            # Comprobamos el rol
            $usuario = $u->buscarUsuario($userName);

            if (($usuario['rol'] ?? '') != "administrador") {
                throw new Exception("No tienes permiso para modificar la carta");
            }

            $productosRecibidos = $this->params['menu'] ?? [];
            $eliminar = $this->params['eliminar'] ?? [];

            $productos = [];

            # Recuperamos los productos que no se eliminan
            foreach ($productosRecibidos as $indice => $producto) {

                if (isset($eliminar[$indice])) {
                    continue;
                }

                $productos[] = [
                    trim($producto[0] ?? ''),
                    trim($producto[1] ?? ''),
                    trim($producto[2] ?? ''),
                    trim($producto[3] ?? ''),
                    trim($producto[4] ?? '')
                ];
            }

            # Añadimos un producto nuevo si se ha rellenado
            $nuevo = $this->params['nuevo'] ?? [];

            if (!empty(array_filter($nuevo, fn($dato) => trim($dato) !== ''))) {

                $productos[] = [
                    trim($nuevo[0] ?? ''),
                    trim($nuevo[1] ?? ''),
                    trim($nuevo[2] ?? ''),
                    trim($nuevo[3] ?? ''),
                    trim($nuevo[4] ?? '')
                ];
            }

            # Guardamos todos los productos
            $m->guardarProductos($productos);

            $statusMsg = "Carta guardada correctamente";

            $productos = $m->leer();

        } catch (Throwable $e) {

            $errorInfo = $e->getMessage();
            include "templates/t_error.php";
            return;
        }

        include "templates/t_gestion_carta.php";
    }

}
