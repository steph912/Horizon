<?php

require_once __DIR__ . '/connection_db.php';

function insertHotel($db, $data) {
    $stmt = $db->prepare("INSERT INTO hotel (
        hotel_name, hotel_availability, hotel_type, hotel_capacity,
        hotel_rating, hotel_description, hotel_price, city_id
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $data['hotel_name'],
        $data['hotel_availability'],
        $data['hotel_type'],
        $data['hotel_capacity'],
        $data['hotel_rating'] . ' étoiles',
        $data['hotel_description'],
        (float)$data['hotel_price'],
        $data['city_id']
    ]);
    return $db->lastInsertId();
}

function insertRoom($db, $data) {
    $stmt = $db->prepare("INSERT INTO room (
        hotel_id, total_room, room_occupancy, room_name, room_description, room_price
    ) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $data['hotel_id'],
        $data['total_room'],
        $data['room_occupancy'],
        $data['room_name'],
        $data['room_description'],
        $data['room_price']
    ]);
}

function getAllCities($db) {
    $stmt = $db->query("SELECT city_id, city_name FROM city ORDER BY city_name ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getHotelNameById($db, $hotel_id) {
    $stmt = $db->prepare("SELECT hotel_name FROM hotel WHERE hotel_id = ?");
    $stmt->execute([$hotel_id]);
    return $stmt->fetchColumn();
}

function insertFlight($db, $data) {
    $stmt = $db->prepare("INSERT INTO flight (
        flight_number, flight_depart_time, flight_arrive_time,
        city_depart_id, city_arrive_id, flight_company_id,
        flight_availability, flight_capacity, flight_price,
        airport_depart_id, airport_arrive_id
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $data['flight_number'],
        $data['flight_depart_time'],
        $data['flight_arrive_time'],
        $data['city_depart_id'],
        $data['city_arrive_id'],
        $data['flight_company_id'],
        $data['flight_availability'],
        $data['flight_capacity'],
        $data['flight_price'],
        $data['airport_depart_id'],
        $data['airport_arrive_id']
    ]);
}

function getAllFlightCompanies($db) {
    $stmt = $db->query("SELECT flight_company_id, flight_company_name FROM flight_company ORDER BY flight_company_name ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAllAirports($db) {
    $stmt = $db->query("SELECT airport_id, airport_name, city_id FROM airport ORDER BY airport_name ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function insertActivity($db, $data) {
    $stmt = $db->prepare("INSERT INTO activity (
        activity_name, city_id, description, is_reservable, activity_type, price, availability
    ) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $data['activity_name'],
        $data['city_id'],
        $data['description'],
        $data['is_reservable'],
        $data['activity_type'],
        $data['price'],
        $data['availability']
    ]);
    return $db->lastInsertId();
}

function insertActivityTheme($db, $activity_id, $theme_id) {
    $stmt = $db->prepare("INSERT INTO activity_theme (activity_id, theme_id) VALUES (?, ?)");
    $stmt->execute([$activity_id, $theme_id]);
}

function insertActivityImage($db, $activity_id, $img_URL, $is_main = true) {
    $stmt = $db->prepare("INSERT INTO activity_image (activity_id, img_URL, is_main) VALUES (?, ?, ?)");
    $stmt->execute([$activity_id, $img_URL, $is_main ? 1 : 0]);
}

function insertTimeslot($db, $activity_id, $slot) {
    $stmt = $db->prepare("INSERT INTO timeslot (
        activity_id, day_of_week, start_time, end_time, duration_minutes, capacity, note
    ) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $activity_id,
        $slot['day_of_week'] ?? null,
        $slot['start_time'] ?? null,
        $slot['end_time'] ?? null,
        $slot['duration_minutes'] ?? null,
        $slot['capacity'] ?? null,
        $slot['note'] ?? null
    ]);
}

function getAllThemes($db) {
    $stmt = $db->query("SELECT theme_id, theme_name FROM theme ORDER BY theme_name ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
