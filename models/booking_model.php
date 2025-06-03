<?php
require_once __DIR__ . '/connection_db.php';
$userId = $_SESSION['user']['id'];

function getBookingsByUser($userId) {
    global $db;
    try {
        $sql = "SELECT booking.*, GROUP_CONCAT(room.room_name SEPARATOR ', ') AS room_names
                FROM booking
                LEFT JOIN roombook ON booking.booking_id = roombook.booking_id
                LEFT JOIN room ON roombook.room_id = room.room_id
                WHERE booking.user_id = ?
                GROUP BY booking.booking_id
                ORDER BY booking.checkin_date DESC";

        $stmt = $db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Erreur : " . $e->getMessage());
    }
}

function addBooking($userId, $checkin, $checkout, $guests, $nights, $amount, $roomIds, $roomQtys) {
    global $db;
    try {
        $stmt = $db->prepare("INSERT INTO booking (user_id, checkin_date, checkout_date, guests, total_night, total_amount)
                              VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$userId, $checkin, $checkout, $guests, $nights, $amount]);

        $bookingId = $db->lastInsertId();

        for ($i = 0; $i < count($roomIds); $i++) {
            for ($j = 0; $j < $roomQtys[$i]; $j++) {
                $stmtRoom = $db->prepare("INSERT INTO roombook (room_id, booking_id) VALUES (?, ?)");
                $stmtRoom->execute([$roomIds[$i], $bookingId]);
            }
        }

        return $bookingId;
    } catch (PDOException $e) {
        die("Erreur lors de la réservation : " . $e->getMessage());
    }
}

function deleteBooking($bookingId, $userId) {
    global $db;
    try {
        $stmt1 = $db->prepare("DELETE FROM roombook WHERE booking_id = ?");
        $stmt1->execute([$bookingId]);

        $stmt2 = $db->prepare("DELETE FROM booking WHERE booking_id = ? AND user_id = ?");
        $stmt2->execute([$bookingId, $userId]);

        return true;
    } catch (PDOException $e) {
        die("Erreur lors de la suppression : " . $e->getMessage());
    }
}
