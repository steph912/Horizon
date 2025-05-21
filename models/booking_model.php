<?php
require_once __DIR__ . '/../models/connection_db_model.php';

try {
    $sql = "SELECT booking.*, GROUP_CONCAT(room.room_name SEPARATOR ', ') AS room_names
            FROM booking
            LEFT JOIN roombook ON booking.booking_id = roombook.booking_id
            LEFT JOIN room ON roombook.room_id = room.room_id
            GROUP BY booking.booking_id
            ORDER BY booking.checkin_date DESC";

    $query = $db->prepare($sql);
    $query->execute();
    $bookings = $query->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
