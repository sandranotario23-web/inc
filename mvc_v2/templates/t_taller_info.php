<?php
    include_once ('views/View.php');
    $view = new View();
    $title = "Garage Info";
    if(!isset($garageInfo) || !is_array($garageInfo)) {
        $garageInfo = [];
    }
?>
<!DOCTYPE html>
<?= $view->htmlStart('ES') ?>
<?= $view->head($title) ?>
<?= $view->bodyStart() ?>
<?= $view->header($title) ?>
<?= $view->mainStart('container') ?>
<?= $view->divStart() ?>
<?= $view->infoBox($garageInfo) ?>
<?= $view->divEnd() ?>
<?= $view->mainEnd() // container ?>
<?= $view->footer() ?>
<?= $view->bodyEnd() ?>
<?= $view->htmlEnd() ?>