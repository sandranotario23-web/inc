<?php

# Iniciamos la sesion
session_start();

# Incluimos el controlador
include "controllers/Controller.php";

# Comprobamos si se ha recibido una accion
if (isset($_POST['action'])) {

    $action = $_POST['action'];

} else if (isset($_GET['action']) && !empty($_GET['action'])) {

    # Guardamos la accion recibida
    $action = $_GET['action'];

} else {

    # Si no hay accion mostramos la pagina principal
    $action = "main";
}

# Guardamos los datos recibidos
$params = array_merge($_GET, $_POST);

# Eliminamos la accion de los parametros
unset($params['action']);

# Comprobamos si hay un usuario conectado
$currentUserName = $_SESSION['user'] ?? null;

# Creamos el controlador
$controller = new Controller($currentUserName, $params);

# Comprobamos si existe la funcion
if (method_exists($controller, $action)) {

    # Ejecutamos la funcion
    $controller->$action();

} else {

    # Si no existe mostramos la pagina principal
    $controller->main();
}

?>
