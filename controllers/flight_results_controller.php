<?php
require_once __DIR__ . '/../models/flight_model.php';
session_start();

$type = $_GET['type_flight'] ?? '1';

$departRaw = $_GET['airport_depart'] ?? '';
$arriveRaw = $_GET['airport_arrive'] ?? '';

$dateAller = $_GET['date_aller'] ?? '';
$dateRetour = $_GET['date_retour'] ?? '';

$guests = $_GET['guests'];
$sort = $_GET['sort'];

function extract_iata($input) {
    preg_match('/- (\w{3})/', $input, $matches);
    return $matches[1] ?? null;
}

$departIATA = extract_iata($departRaw);
$arriveIATA = extract_iata($arriveRaw);

// Validate input
if (!$departIATA || !$arriveIATA || !$dateAller || $guests <= 0) {
    die("Paramètres invalides.");
}

// Get airport IDs
$departID = get_airport_id_by_iata($departIATA);
$arriveID = get_airport_id_by_iata($arriveIATA);

if (!$departID || !$arriveID) {
    die("Aéroports non trouvés");
}

$allerFlights = search_flights($departID, $arriveID, $dateAller, $sort);

if ($type === '1') {
    // Save state for return search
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

