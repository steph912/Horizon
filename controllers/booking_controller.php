<?php
require_once __DIR__ . '/../models/connection_db.php';

// Suppression d'une réservation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_booking_id'])) {
    $bookingId = $_POST['delete_booking_id'];

    try {
        // Supprimer les liaisons dans roombook
        $stmt1 = $db->prepare("DELETE FROM roombook WHERE booking_id = ?");
        $stmt1->execute([$bookingId]);

        // Supprimer la réservation dans booking
        $stmt2 = $db->prepare("DELETE FROM booking WHERE booking_id = ?");
        $stmt2->execute([$bookingId]);

        header('Location: ../views/booking_view.php');
        exit;
    } catch (PDOException $e) {
        die("Erreur lors de la suppression : " . $e->getMessage());
    }
}

// Ajout d'une réservation
if (isset($_POST['submit'])) {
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
}

// Si aucune action connue
header('Location: ../views/room_book_view.php');
exit;
