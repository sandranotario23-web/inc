<?php
    include_once ('views/View.php');
    $view = new View();
    $title = "Garage List";
    if(!isset($garageList_as_key_value) || !is_array($garageList_as_key_value)) {
        $garageList_as_key_value = [];
    }
?>
<!DOCTYPE html>
<?= $view->htmlStart('ES') ?>
<?= $view->head($title) ?>
<?= $view->bodyStart() ?>
<?= $view->header($title) ?>
<?= $view->mainStart('container') ?>
<?= $view->formStart() ?>
<?= $view->select($garageList_as_key_value, 'id') ?>
<?= $view->actionButton('Info', 'infoTaller') ?>
<?= $view->formEnd() ?>
<?= $view->mainEnd() ?>
<?= $view->footer() ?>
<?= $view->bodyEnd() ?>
<?= $view->htmlEnd() ?>