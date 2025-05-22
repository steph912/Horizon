<?php
require_once __DIR__ . '/../models/flight_model.php';
session_start();

// Check if session has retour data
if (!isset($_SESSION['retour']) || !isset($_GET['aller_flight_id'])) {
    die("Session expirée ou requête invalide.");
}

$retourData = $_SESSION['retour'];
$allerFlightId = $_GET['aller_flight_id'];

$departID = $retourData['depart_id'];
$arriveID = $retourData['arrive_id'];
$dateRetour = $retourData['date_retour'];
$sort = $retourData['sort'];
$guests = $retourData['guests'];

$retourFlights = search_flights($departID, $arriveID, $dateRetour, $sort);

require_once __DIR__ . '/../views/flight_results_return_view.php';

