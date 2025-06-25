<?php
session_start();
require_once '../models/company_add_offer_model.php';
extract(getFormData($db));


$popupMessage = $_SESSION['popup_message'] ?? '';
$popupType = $_SESSION['popup_type'] ?? '';
unset($_SESSION['popup_message'], $_SESSION['popup_type']);

if (isset($_GET['error']) && isset($_GET['from']) && $_GET['from'] === 'controller') {
    $popupType = "error";
    switch ($_GET['error']) {
        case 'flight':
            $popupMessage = "Cette offre de vol existe déjà.";
            break;
        case 'flight_time':
            $popupMessage = "La date d'arrivée ne peut pas être avant la date de départ.";
            break;
        case 'hotel':
            $popupMessage = "Cette offre d’hôtel existe déjà.";
            break;
        case 'activity':
            $popupMessage = "Cette offre d’activité existe déjà.";
            break;
        case 'activity_time':
            $popupMessage = "La date de fin de l’activité ne peut pas être avant la date de début.";
            break;
    }
}


require_once __DIR__."/../views/company_add_offer_view.php";