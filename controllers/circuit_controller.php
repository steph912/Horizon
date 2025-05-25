<?php
session_start();
require_once __DIR__.'/../models/circuit_models.php';

$pdo = new PDO('mysql:host=localhost;dbname=voyage;charset=utf8mb4', 'root', '');

$step = $_GET['step'] ?? $_POST['step'] ?? 'name';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['validate_circuit'])) {
    // Mets à jour la session avec les nouvelles valeurs du formulaire
    $_SESSION['circuit_name'] = $_POST['circuit_name'];
    $_SESSION['circuit_participant'] = $_POST['circuit_participant'];
    $_SESSION['current_destination']['ville_depart'] = $_POST['ville_depart'];
    $_SESSION['current_destination']['date_depart'] = $_POST['date_depart'];
    $_SESSION['current_destination']['destination_principale'] = $_POST['destination_principale'];
    $_SESSION['current_destination']['ville_retour'] = $_POST['ville_retour'];
    $_SESSION['current_destination']['date_retour'] = $_POST['date_retour'];
    $_SESSION['current_destination']['destinations_intermediaires'] = $_POST['destinations_intermediaires'] ?? [];

    // Mets à jour les séjours, hôtels et activités
    foreach ($_SESSION['current_destination']['sejours'] as $i => &$sejour) {
        if (isset($_POST['hotels'][$i])) {
            $sejour['hotels'] = [$_POST['hotels'][$i]];
        }
        if (isset($_POST['activities'][$i])) {
            $sejour['activities'] = $_POST['activities'][$i];
        }
    }
    unset($sejour);

    // Redirige vers la page de recherche d'offres
    header('Location: ?step=offers');
    exit;
}

$cities = getAllCities();

$stmt = $pdo->query("SELECT airport_id, airport_name, city_id FROM airport");
$airports = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $airports[$row['city_id']][] = $row;
}

function getAirportId($airport_name, $pdo) {
    $stmt = $pdo->prepare("SELECT airport_id FROM airport WHERE airport_name = ?");
    $stmt->execute([$airport_name]);
    return $stmt->fetchColumn();
}

function getCityId($city_name, $pdo) {
    $stmt = $pdo->prepare("SELECT city_id FROM city WHERE city_name = ?");
    $stmt->execute([$city_name]);
    return $stmt->fetchColumn();
}

if ($step === 'offers') {
    $circuit = $_SESSION['current_destination'];
    $sejours = $circuit['sejours'];
    $participants = $_SESSION['circuit_participant'];

    // On prépare un tableau pour stocker les résultats
    $offre = [
        'vols' => [],
        'hotels' => [],
        'activities' => [],
    ];

    // Construction des étapes (ville + aéroport + date)
    $etapes = [];
    for ($i = 0; $i < count($sejours) - 1; $i++) {
        $depart = $sejours[$i];
        $arrivee = $sejours[$i+1];
        $etapes[] = [
            'ville_depart' => $depart['ville'],
            'aeroport_depart' => $depart['hotels'][0]['airport'] ?? null, // À adapter selon ton POST
            'date_depart' => $depart['date_depart'],
            'ville_arrivee' => $arrivee['ville'],
            'aeroport_arrivee' => $arrivee['hotels'][0]['airport'] ?? null, // À adapter
        ];
    }

    // Recherche des vols pour chaque étape
    foreach ($etapes as $etape) {
        $city_depart_id = getCityId($etape['ville_depart'], $pdo);
        $city_arrivee_id = getCityId($etape['ville_arrivee'], $pdo);

        $stmtVol = $pdo->prepare("
            SELECT * FROM flight
            WHERE city_depart_id = :city_depart
              AND city_arrive_id = :city_arrivee
              AND DATE(flight_depart_time) = :date
              AND flight_availability > 0
              AND flight_capacity >= :participants
            ORDER BY flight_depart_time ASC
            LIMIT 1
        ");
        $stmtVol->execute([
            'city_depart' => $city_depart_id,
            'city_arrivee' => $city_arrivee_id,
            'date' => $etape['date_depart'],
            'participants' => $participants
        ]);
        $vol = $stmtVol->fetch(PDO::FETCH_ASSOC);
        if ($vol) $offre['vols'][] = $vol;
    }

    // 3. Pour chaque séjour, récupérer un hôtel correspondant
    foreach ($sejours as $sejour) {
        $city_id = getCityId($sejour['ville'], $pdo);
        $hotel_type = $sejour['hotels'][0]['hebergement_type'] ?? null;
        $etoiles = $sejour['hotels'][0]['etoiles'] ?? null;
        $nb_chambres = $sejour['hotels'][0]['nb_chambres'] ?? 1;

        $sql = "SELECT * FROM hotel WHERE city_id = :city AND hotel_availability = 1";
        $params = ['city' => $city_id];

        if ($hotel_type && $hotel_type !== 'Aucune') {
            $sql .= " AND hotel_type = :type";
            $params['type'] = $hotel_type;
        }
        if ($etoiles && $etoiles !== 'Aucune') {
            $sql .= " AND hotel_category = :etoiles";
            $params['etoiles'] = $etoiles . ' étoile' . ($etoiles > 1 ? 's' : '');
        }

        $sql .= " LIMIT 1";
        $stmtHotel = $pdo->prepare($sql);
        $stmtHotel->execute($params);
        $hotel = $stmtHotel->fetch(PDO::FETCH_ASSOC);
        if ($hotel) $offre['hotels'][] = $hotel;
    }

    // 4. Pour chaque séjour, récupérer les activités sélectionnées
    foreach ($sejours as $sejour) {
        $stmt = $pdo->prepare("SELECT city_id FROM city WHERE city_name = ?");
        $stmt->execute([$sejour['ville']]);
        $city_id = $stmt->fetchColumn();

        if (!empty($sejour['activities'])) {
            foreach ($sejour['activities'] as $activity_name) {
                if ($activity_name === "Aucune activité") continue;
                $stmtAct = $pdo->prepare("
                    SELECT * FROM activity
                    WHERE city_id = :city
                      AND activity_name = :name
                      AND availability = 1
                    LIMIT 1
                ");
                $stmtAct->execute([
                    'city' => $city_id,
                    'name' => $activity_name
                ]);
                $activity = $stmtAct->fetch(PDO::FETCH_ASSOC);
                if ($activity) $offre['activities'][] = $activity;
            }
        }
    }

}

require_once __DIR__."/../views/circuit_view.php";