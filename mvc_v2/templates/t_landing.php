<?php
    include_once ('views/View.php');
    $view = new View();
    $title = "Bienvenido/a";
?>
<!DOCTYPE html>
<?= $view->htmlStart('ES') ?>
<?= $view->head($title) ?>
<?= $view->bodyStart() ?>
<?= $view->header($title) ?>
<?= $view->mainStart('container') ?>
<?= $view->divStart() ?>
<?= $view->actionHref('Talleres', 'talleres') ?>
<?= $view->divEnd() // saludo ?>
<?= $view->mainEnd() // container ?>
<?= $view->footer() ?>
<?= $view->bodyEnd() ?>
<?= $view->htmlEnd() ?>