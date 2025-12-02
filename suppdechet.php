<?php

if (!isset($_GET['id'])) {
    die("ID manquant");
}

$idDechet = $_GET['id'];

require_once "C:/xampppp/htdocs/ecotrack/Controller/DechetController.php";
$controller = new DechetController();

$controller->removeDechet($idDechet);

// Redirection
header("Location: index.php?page=listdechet");
exit;
