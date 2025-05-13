<?php
require_once '../dev.php';
require_once '../models/company_add_offer_model.php';

$action = $_GET['action'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'submit') {
    $type = $_POST['type'];
    switch ($type) {
        case 'flight':
            insertFlight($pdo, $_POST);
            $message = "Vol ajouté.";
            break;
        case 'hotel':
            insertHotel($pdo, $_POST);
            $message = "Hôtel ajouté.";
            break;
        case 'activity':
            insertActivity($pdo, $_POST);
            $message = "Activité ajoutée.";
            break;
        default:
            $message = "Type d’offre inconnu.";
    }
}
$cities = getCities($pdo);
