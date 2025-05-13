<?php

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

function getFlightCompanyId($db, $name) {
    $stmt = $db->prepare("SELECT flight_company_id FROM flight_company WHERE flight_company_name = ?");
    $stmt->execute([$name]);
    $row = $stmt->fetch();
    return $row ? $row['flight_company_id'] : null;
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
        getFlightCompanyId($db, $data['flight_company_name']),
        1,
        (int)$data['flight_capacity']
    ]);
}

// INSERTION: HOTEL
function insertHotel($db, $data) {
    $stmt = $db->prepare("INSERT INTO hotel (
        hotel_name, hotel_availability, hotel_type, hotel_capacity,
        hotel_category, hotel_rating, hotel_description, hotel_price, city_id
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->execute([
        $data['hotel_name'],
        1,
        $data['hotel_type'],
        1,
        $data['hotel_category'] . ' étoiles',
        (int)$data['hotel_category'],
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
