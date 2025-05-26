<?php
require_once __DIR__ . '/../models/flight_model.php';
session_start();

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


//HANDLING TIME DISPLAY
//get time zone of airports depart and arrive
$departTZ = getTZByAirportID($departID);
$arriveTZ = getTZByAirportID($arriveID);

foreach($retourFlights as &$flight){
    //add local time display fields to each flight
    $flight['local_depart_time'] = convertTZ($flight['flight_depart_time'], $departTZ);
    $flight['local_arrive_time'] = convertTZ($flight['flight_arrive_time'], $arriveTZ);

    $departUTC = new DateTime($flight['flight_depart_time'], new DateTimeZone('UTC'));
    $arriveUTC = new DateTime($flight['flight_arrive_time'], new DateTimeZone('UTC'));
    $interval = $departUTC->diff($arriveUTC);

     //add readable duration like "11h 15m"
    $hours = $interval->h + ($interval->d * 24); // add days if flight is overnight
    $minutes = $interval->i;
    $flight['flight_duration'] = sprintf('%dh %02dm', $hours, $minutes);
}

require_once __DIR__ . '/../views/flight_results_retour_view.php';

