<?php
require_once __DIR__ . '/../models/flight_model.php';
session_start();

$type = $_GET['type_flight'];
$guests = $_GET['guests'] ?? $_SESSION['retour']['guests'];
$sort = $_GET['sort'] ?? '';

//fonction auxilaire pour convertir timezone par défault UTC en db -> local timezone
function convertLocalTZ($flights, $departID, $arriveID) {
    $departTZ = getTZByAirportID($departID);
    $arriveTZ = getTZByAirportID($arriveID);
    return flights_withLocalTZ($flights, $departTZ, $arriveTZ);
}

// VOL RETOUR HANDLING
    if (isset($_GET['aller_flight_id']) && isset($_SESSION['retour'])) {
        //vérifie si vol aller est bien enregistré 
        $allerFlightId = $_GET['aller_flight_id'];
        $retourData = $_SESSION['retour'];

        $departID = $retourData['depart_id'];
        $arriveID = $retourData['arrive_id'];
        $dateRetour = $retourData['date_retour'];

        $retourFlights = search_flights($departID, $arriveID, $dateRetour, $guests, $retourData['sort']);
        $retourFlights = convertLocalTZ($retourFlights, $departID, $arriveID);

        $isRetour = true; //serve as a flag to verifiy whether view is an aller or retour page
        $flights = $retourFlights;

        require_once __DIR__ . '/../views/flight_results_view.php';

// VOL ALLER HANDLING
} elseif (isset($_GET['airport_depart'], $_GET['airport_arrive'], $_GET['date_aller'], $_GET['guests'])) {
    $departInput = $_GET['airport_depart'];
    $arriveInput = $_GET['airport_arrive'];
    $dateAller = $_GET['date_aller'];
    //si user choisi aller-simple -> date_retour devient null
    $dateRetour = $_GET['date_retour'] ?? '';
    
    //extract IATA_code des aéroports de départ et d'arrivée
    $departIATA = extract_iata($departInput);
    $arriveIATA = extract_iata($arriveInput);

    if (!$departIATA || !$arriveIATA || !$dateAller || $guests <= 0) {
        die("Paramètres invalides.");
    }

    $departID = getAirportIDbyIATA($departIATA);
    $arriveID = getAirportIDbyIATA($arriveIATA);
    //GUARD si aucun aéroport est trouvé par IATA code
    if (!$departID || !$arriveID) die ("Aéroports non trouvés");

    $allerFlights = search_flights($departID, $arriveID, $dateAller, $guests, $sort);
    $allerFlights = convertLocalTZ($allerFlights, $departID, $arriveID);

    //si c'est un trajet d'aller-retour 
    //-> enregistrer les données pour la recherche de vols retour
    if ($type === '1') {
        $_SESSION['retour'] = [
            'type' => $type,
            'depart_id' => $arriveID,
            'arrive_id' => $departID,
            'date_retour' => $dateRetour,
            'sort' => $sort,
            'guests' => $guests
        ];
    } else {
        unset($_SESSION['retour']);
    }

    $isRetour = false; //serve as a flag to verifiy whether view is an aller or retour page
    $flights = $allerFlights;

    require_once __DIR__ . '/../views/flight_results_view.php';

} else {
    die("Requête invalide.");
}
