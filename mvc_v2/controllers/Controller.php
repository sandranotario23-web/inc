<?php

class Controller {
    public function main() : void {

        include ('templates/t_landing.php');
    }

    public function talleres() : void {
        $garageList = [];
        $errorInfo = '';

        try {
            include_once "model/Taller.php";
            $t = new Taller();
            $garageList = $t->getAll();
        } catch (Throwable $e) {
            $errorInfo = $e->getMessage();
        }
        if(!empty($garageList)) {
            $garageList_as_key_value = [];
            foreach($garageList as $g) {
                if((isset($g['id']) && isset($g['nombre']))) {
                    $garageList_as_key_value[$g['id']] = $g['nombre'];
                }
            }
            $garageList = $garageList_as_key_value;

            include ('templates/t_talleres_form.php');
        } else {
            if(empty($errorInfo)) {
                $errorInfo = 'Unknown error';
            } 
            include ('templates/t_error.php');
        }
    }

    public function infoTaller() : void {
        $garageInfo = [];
        $errorInfo = '';

        if(empty($_GET['id'])) {
            $errorInfo = 'Garage id not set';
            include ('templates/t_error.php');

        } else {
            $id = $_GET['id'];
            try {
                include_once "model/Taller.php";
                $t = new Taller();
                $garageInfo = $t->getOne($id);
            } catch (Throwable $e) {
                $errorInfo = $e->getMessage();
            }
        }
        if(!empty($garageInfo)) {
            include ('templates/t_taller_info.php');
        } else {
            if(empty($errorInfo)) {
                $errorInfo = 'Unknown error';
            }
            include ('templates/t_error.php');
        }
    }

    public function showActionNotDefinedError() : void {
        $errorInfo = 'Action not defined';
        include ('templates/t_error.php');
    }

    public function showMethodError(string $methodName) : void {
        $errorInfo = 'method not found';
        include ('templates/t_error.php');
    }
}