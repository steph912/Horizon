<?php
require_once __DIR__ . '/../models/connection_db.php';

if (isset($_POST['submit'])) {
    // Données principales
    $checkin = $_POST['checkin_date'] ?? null;
    $checkout = $_POST['checkout_date'] ?? null;
    $guests = $_POST['guests'] ?? 0;
    $amount = $_SESSION['total_amount'] ?? 0;

    try {
        // Insertion dans booking
        $stmt = $db->prepare("INSERT INTO booking (total_guests, checkin_date, checkout_date, total_amount)
        VALUES (?, ?, ?, ?)");
        $stmt->execute([$guests, $checkin, $checkout, $amount]);

        $bookingId = $db->lastInsertId();

        // Insertion dans roombook
        $roomIds = $_POST['room_id'] ?? [];
        $roomQtys = $_POST['room_qty'] ?? [];

        for ($i = 0; $i < count($roomIds); $i++) {
            for ($j = 0; $j < $roomQtys[$i]; $j++) {
                $stmtRoom = $db->prepare("INSERT INTO roombook (room_id, booking_id) VALUES (?, ?)");
                $stmtRoom->execute([$roomIds[$i], $bookingId]);
            }
        }

        header('Location: ../views/booking_view.php');
        exit;
    } catch (PDOException $e) {
        die("Erreur lors de la réservation : " . $e->getMessage());
    }
} else {
    header('Location: ../views/room_book_view.php');
    exit;
}
