<?php

require_once 'connection_db.php';

function getCountries($db) {
    $stmt = $db->query("SELECT country_id, country_name FROM country ORDER BY country_name");
    return $stmt->fetchAll();
}

function getCities($db) {
    $stmt = $db->query("SELECT city_id, city_name FROM city ORDER BY city_name");
    return $stmt->fetchAll();
}

function getCitiesByCountry($db, $country_id) {
    $stmt = $db->prepare("SELECT city_id, city_name FROM city WHERE country_id = ? ORDER BY city_name");
    $stmt->execute([$country_id]);
    return $stmt->fetchAll();
}

function getHotels($db) {
    $stmt = $db->query("SELECT hotel_name FROM hotel");
    return $stmt->fetchAll();
}

function getFlightCompanies($db) {
    $stmt = $db->query("SELECT flight_company_name FROM flight_company");
    return $stmt->fetchAll();
}

function getOrCreateFlightCompanyId($db, $name) {
    $name = trim($name);
    $stmt = $db->prepare("SELECT flight_company_id FROM flight_company WHERE LOWER(TRIM(flight_company_name)) = LOWER(TRIM(?))");
    $stmt->execute([$name]);
    $row = $stmt->fetch();

    if ($row) {
        return $row['flight_company_id'];
    }
    $insert = $db->prepare("INSERT INTO flight_company (flight_company_name) VALUES (?)");
    $insert->execute([$name]);

    return $db->lastInsertId();
}


// INSERTION: FLIGHT
function insertFlight($db, $data) {
    $stmt = $db->prepare("INSERT INTO flight (
        flight_depart_time, flight_arrive_time,
        city_depart_id, city_arrive_id,
        flight_company_id, flight_availability, flight_capacity
    ) VALUES (?, ?, ?, ?, ?, ?, ?)");

    $stmt->execute([
        $data['flight_depart_time'],
        $data['flight_arrive_time'],
        $data['city_depart_id'],
        $data['city_arrive_id'],
        getOrCreateFlightCompanyId($db, $data['flight_company_name']), 
        1,
        (int)$data['flight_capacity']
    ]);
}

// INSERTION: HOTEL
function insertHotel($db, $data) {
    $stmt = $db->prepare("INSERT INTO hotel (
        hotel_name, hotel_availability, hotel_type, hotel_capacity,
        hotel_category, hotel_description, hotel_price, city_id
    ) VALUES (?, 1, ?, 1, ?, ?, ?, ?)");

    $stmt->execute([
        $data['hotel_name'],
        $data['hotel_type'],
        $data['hotel_category'] . ' étoiles',
        $data['hotel_description'],
        (float)$data['hotel_price'],
        $data['city_id']
    ]);
}

// INSERTION: ACTIVITY
function insertActivity($db, $data) {
    $stmt = $db->prepare("INSERT INTO activities (
        activity_name, city_id, activity_availability,
        activity_description, activity_capacity,
        activity_start_time, activity_end_time
    ) VALUES (?, ?, ?, ?, ?, ?, ?)");

    $stmt->execute([
        $data['activity_name'],
        $data['city_id'],
        1,
        $data['activity_description'],
        50,
        $data['activity_start_time'],
        $data['activity_end_time']
    ]);
}

// FLIGHT - vérifie si un vol identique existe
function flightOfferExists($db, $data) {
    $stmt = $db->prepare("
        SELECT 1 FROM flight
        WHERE flight_company_id = ?
        AND city_depart_id = ?
        AND city_arrive_id = ?
        AND flight_depart_time = ?
    ");
    $stmt->execute([
        getOrCreateFlightCompanyId($db, $data['flight_company_name']),
        $data['city_depart_id'],
        $data['city_arrive_id'],
        $data['flight_depart_time']
    ]);
    return $stmt->fetch() !== false;
}

// HOTEL - vérifie si un hôtel du même nom existe dans la même ville
function hotelOfferExists($db, $data) {
    $stmt = $db->prepare("
        SELECT 1 FROM hotel
        WHERE hotel_name = ?
        AND city_id = ?
    ");
    $stmt->execute([
        $data['hotel_name'],
        $data['city_id']
    ]);
    return $stmt->fetch() !== false;
}

// ACTIVITY - vérifie si une activité du même nom existe dans la même ville
function activityOfferExists($db, $data) {
    $stmt = $db->prepare("
        SELECT 1 FROM activities
        WHERE activity_name = ?
        AND city_id = ?
        AND activity_start_time = ?
    ");
    $stmt->execute([
        $data['activity_name'],
        $data['city_id'],
        $data['activity_start_time']
    ]);
    return $stmt->fetch() !== false;
}

function getFormData($db) {
    $countries = getCountries($db);
    $flightCompanies = getFlightCompanies($db);
    $hotels = getHotels($db);

    // Vol
    $vol_country_id = $_POST['vol_country_id'] ?? null;
    $city_depart_id = $_POST['city_depart_id'] ?? null;
    $arrival_country_id = $_POST['arrival_country_id'] ?? null;
    $city_arrive_id = $_POST['city_arrive_id'] ?? null;
    $flight_company_name = $_POST['flight_company_name'] ?? null;
    $flight_depart_time = $_POST['flight_depart_time'] ?? null;
    $flight_arrive_time = $_POST['flight_arrive_time'] ?? null;
    $flight_capacity = $_POST['flight_capacity'] ?? null;
    $vol_cities = $vol_country_id ? getCitiesByCountry($db, $vol_country_id) : [];
    $arrival_cities = $arrival_country_id ? getCitiesByCountry($db, $arrival_country_id) : [];

    // Hôtel
    $hotel_country_id = $_POST['hotel_country_id'] ?? null;
    $hotel_cities = $hotel_country_id ? getCitiesByCountry($db, $hotel_country_id) : [];

    // Activité
    $activity_country_id = $_POST['activity_country_id'] ?? null;
    $activity_cities = $activity_country_id ? getCitiesByCountry($db, $activity_country_id) : [];

    return compact(
        'countries', 'flightCompanies', 'hotels',
        'vol_country_id', 'city_depart_id', 'arrival_country_id', 'city_arrive_id',
        'flight_company_name', 'flight_depart_time', 'flight_arrive_time', 'flight_capacity',
        'vol_cities', 'arrival_cities',
        'hotel_country_id', 'hotel_cities',
        'activity_country_id', 'activity_cities'
    );
}