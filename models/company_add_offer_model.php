<?php

require_once 'connection_db.php';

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