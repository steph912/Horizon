<?php

function getCities($pdo) {
    $stmt = $pdo->query("
        SELECT city.city_id, city.city_name, country.country_name
        FROM city
        JOIN country ON city.country_id = country.country_id
        ORDER BY country.country_name, city.city_name
    ");
    return $stmt->fetchAll();
}

function insertFlight($pdo, $data) {
    $depart = $data['departure_datetime'];
    $arrive = $data['arrival_datetime'];
    $city_depart_id = (int) $data['departure_city_id'];
    $city_arrive_id = (int) $data['arrival_city_id'];
    $capacity = (int) $data['flight_capacity'];
    $availability = isset($data['flight_availability']) ? 1 : 0;

    $sql = "INSERT INTO flight (
        flight_depart_time, flight_arrive_time,
        city_depart_id, city_arrive_id,
        flight_company_id, flight_availability, flight_capacity
    ) VALUES (
        '$depart', '$arrive',
        $city_depart_id, $city_arrive_id,
        1, $availability, $capacity
    )";
    $pdo->exec($sql);
}

function insertHotel($pdo, $data) {
    $name = $data['title'];
    $desc = $data['description'];
    $rating = (int) $data['rating'];
    $city_id = (int) $data['city_id'];
    $availability = 1;
    $capacity = 100;
    $type = 'standard';
    $category = '3 étoiles';

    $sql = "INSERT INTO hotel (
        hotel_name, hotel_availability,
        hotel_type, hotel_capacity,
        hotel_category, hotel_rating,
        hotel_description, city_id
    ) VALUES (
        '$name', $availability,
        '$type', $capacity,
        '$category', $rating,
        '$desc', $city_id
    )";
    $pdo->exec($sql);
}

function insertActivity($pdo, $data) {
    $name = $data['title'];
    $desc = $data['description'];
    $date = $data['availability'];
    $start = "$date 09:00:00";
    $end = "$date 12:00:00";
    $city_id = (int) $data['city_id'];
    $capacity = 50;
    $availability = 1;

    $sql = "INSERT INTO activities (
        activity_name, city_id,
        activity_availability, activity_description,
        activity_capacity, activity_start_time, activity_end_time
    ) VALUES (
        '$name', $city_id,
        $availability, '$desc',
        $capacity, '$start', '$end'
    )";
    $pdo->exec($sql);
}
