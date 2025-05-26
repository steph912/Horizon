<?php
require_once __DIR__ . '/../models/flight_model.php';
session_start();

$type = $_GET['type_flight'] ?? '1';

$departInput = $_GET['airport_depart'] ?? '';
$arriveInput = $_GET['airport_arrive'] ?? '';

$dateAller = $_GET['date_aller'] ?? '';
$dateRetour = $_GET['date_retour'] ?? '';

$guests = $_GET['guests'];
$sort = $_GET['sort'];

function extract_iata($input) {
    preg_match('/- (\w{3})/', $input, $matches);
    return $matches[1] ?? null;
}

$departIATA = extract_iata($departInput);
$arriveIATA = extract_iata($arriveInput);

if (!$departIATA || !$arriveIATA || !$dateAller || $guests <= 0) {
    die("Paramètres invalides.");
}

$departID = getAirportIDbyIATA($departIATA);
$arriveID = getAirportIDbyIATA($arriveIATA);

if (!$departID || !$arriveID) {
    die("Aéroports non trouvés");
}
$allerFlights = search_flights($departID, $arriveID, $dateAller, $sort);


//HANDLING TIME DISPLAY

$departTZ = getTZByAirportID($departID);
$arriveTZ = getTZByAirportID($arriveID);

//add local time display fields to each flight
foreach($allerFlights as &$flight){
    $flight['local_depart_time'] = convertTZ($flight['flight_depart_time'], $departTZ);
    $flight['local_arrive_time'] = convertTZ($flight['flight_arrive_time'], $arriveTZ);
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

