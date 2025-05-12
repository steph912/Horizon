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
    $depart = htmlspecialchars($data['flight_depart_time']);
    $arrive = htmlspecialchars($data['flight_arrive_time']);
    $city_depart_id = (int)$data['city_depart_id'];
    $city_arrive_id = (int)$data['city_arrive_id'];
    $capacity = (int)$data['flight_capacity'];
    $availability = isset($data['flight_availability']) ? 1 : 0;

    $sql = "INSERT INTO flight (flight_id, flight_depart_time, flight_arrive_time, city_depart_id, city_arrive_id, flight_company_id, flight_availability, flight_capacity)
            VALUES (NULL, '$depart', '$arrive', $city_depart_id, $city_arrive_id, 1, $availability, $capacity)";
    $pdo->exec($sql);
}

function insertHotel($pdo, $data) {
    $name = htmlspecialchars($data['hotel_name']);
    $type = htmlspecialchars($data['hotel_type']);
    $category = htmlspecialchars($data['hotel_category']);
    $desc = htmlspecialchars($data['hotel_description']);
    $city_id = (int)$data['city_id'];
    $capacity = (int)$data['hotel_capacity'];
    $availability = isset($data['hotel_availability']) ? 1 : 0;

    $sql = "INSERT INTO hotel (hotel_id, hotel_name, hotel_availability, hotel_type, hotel_capacity, hotel_category, hotel_description, city_id)
            VALUES (NULL, '$name', $availability, '$type', $capacity, '$category', '$desc', $city_id)";
    $pdo->exec($sql);
}

function insertActivity($pdo, $data) {
    $name = htmlspecialchars($data['activity_name']);
    $desc = htmlspecialchars($data['activity_description']);
    $start = htmlspecialchars($data['activity_start_time']);
    $end = htmlspecialchars($data['activity_end_time']);
    $city_id = (int)$data['city_id'];
    $capacity = (int)$data['activity_capacity'];
    $availability = isset($data['activity_availability']) ? 1 : 0;

    $sql = "INSERT INTO activities (activity_id, activity_name, city_id, activity_availability, activity_description, activity_capacity, activity_start_time, activity_end_time)
            VALUES (NULL, '$name', $city_id, $availability, '$desc', $capacity, '$start', '$end')";
    $pdo->exec($sql);
}
