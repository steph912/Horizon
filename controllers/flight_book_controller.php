<?php
session_start();
require_once __DIR__ . '/../models/flight_model.php';

$flights = [];
$type = '';
$guests = isset($_POST['guests']) && is_numeric($_POST['guests']) ? (int) $_POST['guests'] : 1;
$totalPrice = 0;

// Aller-simple
if (isset($_POST['flight_id']) && !isset($_POST['aller_flight_id']) && !isset($_POST['retour_flight_id'])) {
    $flight = getFlightById($_POST['flight_id']);
    if (!$flight) {
        die("Vol introuvable.");
    }

    $type = 'Aller-simple';
    $flights = flights_withLocalTZ([$flight], $flight['departTZ'], $flight['arriveTZ']);
    $totalPrice = $flight['flight_price'] * $guests;
}

// Aller-Retour
elseif (isset($_POST['aller_flight_id']) && isset($_POST['retour_flight_id'])) {
    $allerFlight = getFlightById((int) $_POST['aller_flight_id']);
    $retourFlight = getFlightById((int) $_POST['retour_flight_id']);

    if (!$allerFlight || !$retourFlight) {
        die("Un des vols sélectionnés est introuvable.");
    }

    $type = 'Aller-Retour';
    $flights = array_merge(
        flights_withLocalTZ([$allerFlight], $allerFlight['departTZ'], $allerFlight['arriveTZ']),
        flights_withLocalTZ([$retourFlight], $retourFlight['departTZ'], $retourFlight['arriveTZ'])
    );
    $totalPrice = ($allerFlight['flight_price'] + $retourFlight['flight_price']) * $guests;

} else {
    die("Aucun vol sélectionné.");
}

require_once __DIR__ . '/../views/flight_book_view.php';
