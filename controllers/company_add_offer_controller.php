<?php
require_once '../dev.php';
require_once '../models/company_add_offer_model.php';

$action = $_GET['action'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'submit') {
    $type = $_POST['type'];

    if ($type === 'flight') {
        insertFlight($pdo, $_POST);
        $message = "Vol ajouté.";
    } elseif ($type === 'hotel') {
        insertHotel($pdo, $_POST);
        $message = "Hôtel ajouté.";
    } elseif ($type === 'activity') {
        insertActivity($pdo, $_POST);
        $message = "Activité ajoutée.";
    } else {
        $message = "Type inconnu.";
    }
}

$cities = getCities($pdo);
