<?php
require_once __DIR__ . '/../models/flight_model.php';
session_start();

$type = $_GET['type_flight'] ?? '1';
//get airport
$departInput = $_GET['airport_depart'] ?? '';
$arriveInput = $_GET['airport_arrive'] ?? '';
//get date aller retour
$dateAller = $_GET['date_aller'] ?? '';
$dateRetour = $_GET['date_retour'] ?? '';
//number of guests
$guests = $_GET['guests'];
$sort = $_GET['sort'];

//extract iata_code in the input array
$departIATA = extract_iata($departInput);
$arriveIATA = extract_iata($arriveInput);
//verifie si tout va bien
if (!$departIATA || !$arriveIATA || !$dateAller || $guests <= 0) {
    die("Paramètres invalides.");
}


//get airport ID by IATA code
$departID = getAirportIDbyIATA($departIATA);
$arriveID = getAirportIDbyIATA($arriveIATA);

if (!$departID || !$arriveID) {
    die("Aéroports non trouvés");
}

$allerFlights = search_flights($departID, $arriveID, $dateAller, $sort);


//HANDLING TIME DISPLAY
//get time zone of airports depart and arrive
$departTZ = getTZByAirportID($departID);
$arriveTZ = getTZByAirportID($arriveID);

foreach($allerFlights as &$flight){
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


if ($type === '1') {
    //save state for return search
    $_SESSION['retour'] = [
        'type' => $type,
        'depart_id' => $arriveID,
        'arrive_id' => $departID,
        'date_retour' => $dateRetour,
        'sort' => $sort,
        'guests' => $guests
    ];
}

require_once __DIR__ . '/../views/flight_results_view.php';

