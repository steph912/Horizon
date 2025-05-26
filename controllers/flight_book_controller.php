<?php
session_start();
require_once __DIR__ . '/../models/flight_model.php'; 

if (!isset($_POST['flight_id']) && (!isset($_POST['aller_flight_id']) || !isset($_POST['retour_flight_id']))) {
    die("Aucun vol sélectionné.");
}

$guests = isset($_POST['guests']) ? (int) $_POST['guests'] : 1;

//aller-simple vol
if (isset($_POST['flight_id'])) {
    $flight = getFlightById((int) $_POST['flight_id']);

    if (!$flight) die("Vol introuvable.");

    $totalPrice = $flight['flight_price'] * $guests;

    $_SESSION['flight_booking'] = [
        'type' => 'Aller-simple',
        'guests' => $guests,
        'flights' => [$flight],
        'total_price' => $totalPrice
    ];
}
//Aller-Retour vol
elseif (isset($_POST['aller_flight_id']) && isset($_POST['retour_flight_id'])) {
    $allerFlight = getFlightById((int) $_POST['aller_flight_id']);
    $retourFlight = getFlightById((int) $_POST['retour_flight_id']);

    if (!$allerFlight || !$retourFlight) die("Un des vols est introuvable.");

    $totalPrice = ($allerFlight['flight_price'] + $retourFlight['flight_price']) * $guests;

    $_SESSION['flight_booking'] = [
        'type' => 'Aller-Retour',
        'guests' => $guests,
        'flights' => [$allerFlight, $retourFlight],
        'total_price' => $totalPrice
    ];
}

require_once __DIR__ . '/../views/flight_book_view.php';
