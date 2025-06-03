<?php
require_once 'connection_db.php';

function getAllCities(){
    global $db;
    $sql = "SELECT * FROM city ORDER BY city_name";
    $query = $db->prepare($sql);
    $query->execute();
    return $query->fetchAll();
}

function findFlight($ville_depart, $ville_arrivee, $date_depart) {
    global $db;
    $sql = "SELECT * FROM flight 
            WHERE city_depart_id = :depart 
              AND city_arrive_id = :arrivee 
              AND DATE(flight_depart_time) = :date";
    $query = $db->prepare($sql);
    $query->execute([
        ':depart' => $ville_depart,
        ':arrivee' => $ville_arrivee,
        ':date' => $date_depart
    ]);
    return $query->fetchAll();
}

function findHotel($ville, $type, $etoiles) {
    global $db;
    $sql = "SELECT * FROM hotel 
            WHERE city_id = :ville 
              AND hotel_type = :type 
              AND hotel_rating = :etoiles";
    $query = $db->prepare($sql);
    $query->execute([
        ':ville' => $ville,
        ':type' => $type,
        ':etoiles' => $etoiles
    ]);
    return $query->fetchAll();
}

function getThemeIdByName($theme_name) {
    global $db;
    $sql = "SELECT theme_id FROM theme WHERE theme_name = :name";
    $query = $db->prepare($sql);
    $query->execute([':name' => $theme_name]);
    $row = $query->fetch();
    return $row ? $row['theme_id'] : null;
}

function findActivities($ville, $theme) {
    global $db;
    $sql = "SELECT a.* FROM activity a
            JOIN activity_theme at ON a.activity_id = at.activity_id
            WHERE a.city_id = :ville AND at.theme_id = :theme";
    $query = $db->prepare($sql);
    $query->execute([
        ':ville' => $ville,
        ':theme' => $theme
    ]);
    return $query->fetchAll();
}

function getCityNameById($id) {
    global $db;
    $q = $db->prepare("SELECT city_name FROM city WHERE city_id = ?");
    $q->execute([$id]);
    $row = $q->fetch();
    return $row ? $row['city_name'] : $id;
}

function getFlightCompanyNameById($id) {
    global $db;
    $q = $db->prepare("SELECT flight_company_name FROM flight_company WHERE flight_company_id = ?");
    $q->execute([$id]);
    $row = $q->fetch();
    return $row ? $row['flight_company_name'] : $id;
}

function getThemeNameById($id) {
    global $db;
    $q = $db->prepare("SELECT theme_name FROM theme WHERE theme_id = ?");
    $q->execute([$id]);
    $row = $q->fetch();
    return $row ? $row['theme_name'] : $id;
}

function getCityIdByName($city_name, $cities) {
    foreach ($cities as $city) {
        if ($city['city_name'] === $city_name) return $city['city_id'];
    }
    return null;
}

// Récupération des aéroports pour la vue JS
function getAllAirports() {
    global $db;
    $sql = "SELECT * FROM airport";
    $query = $db->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_ASSOC);
}


function insertCircuit($circuit_name) {

    global $db;

    $sql = "INSERT INTO `circuit` (`circuit_id`, `circuit_name`) VALUES (NULL, :circuit_name)";
    $query = $db->prepare($sql);
    $query->execute([
        ':circuit_name' => $circuit_name
    ]);

    return $db->lastInsertId();

}

function insertCircuitDetails($circuit_id, $user_id, $activity_id, $booking_id, $flight_id, $step) {

    global $db;

    $sql = "INSERT INTO `circuit_relation` (`circuit_relation_id`, `circuit_id`, `user_id`, `activity_id`, `booking_id`, `flight_id`, `step`) 
            VALUES (NULL, :circuit_id, :user_id, :activity_id, :booking_id, :flight_id, :step)";
    $query = $db->prepare($sql);
    $query->execute([
        ':circuit_id' => $circuit_id,
        ':user_id' => $user_id,
        ':activity_id' => $activity_id,
        ':booking_id' => $booking_id,
        ':flight_id' => $flight_id,
        ':step' => $step
    ]);
}