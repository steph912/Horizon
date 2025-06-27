<?php
require_once __DIR__ . '/connection_db.php';
$userId = $_SESSION['user']['id'];

//HOTELS
function getBookingsByUser($userId) {
    global $db;
    try {
        $sql = "SELECT hotel_booking.*, GROUP_CONCAT(room.room_name SEPARATOR ', ') AS room_names
                FROM hotel_booking
                LEFT JOIN roombook ON hotel_booking.booking_id = roombook.booking_id
                LEFT JOIN room ON roombook.room_id = room.room_id
                WHERE hotel_booking.user_id = ?
                GROUP BY hotel_booking.booking_id
                ORDER BY hotel_booking.checkin_date DESC";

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
        $stmt = $db->prepare("INSERT INTO hotel_booking (user_id, checkin_date, checkout_date, guests, total_night, total_amount)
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

        $stmt2 = $db->prepare("DELETE FROM hotel_booking WHERE booking_id = ? AND user_id = ?");
        $stmt2->execute([$bookingId, $userId]);

        return true;
    } catch (PDOException $e) {
        die("Erreur lors de la suppression : " . $e->getMessage());
    }
}

//VOLS

function getFlightBookingByUser($userId) {
    global $db;
    try {
        $sql = "
            SELECT 
                fb.*,
                f.flight_number,
                f.flight_depart_time,
                f.flight_arrive_time,
                f.flight_price,
                dep_airport.airport_name AS depart_airport,
                arr_airport.airport_name AS arrive_airport,
                dep_city.city_name AS depart_city,
                arr_city.city_name AS arrive_city
            FROM flight_booking fb
            JOIN flight f ON fb.flight_id = f.flight_id
            JOIN airport dep_airport ON f.airport_depart_id = dep_airport.airport_id
            JOIN airport arr_airport ON f.airport_arrive_id = arr_airport.airport_id
            JOIN city dep_city ON f.city_depart_id = dep_city.city_id
            JOIN city arr_city ON f.city_arrive_id = arr_city.city_id
            WHERE fb.user_id = ?
            ORDER BY fb.id DESC";

        $stmt = $db->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Erreur lors de la récupération des réservations de vol : " . $e->getMessage());
    }
}

function addFlightBooking($userId, $flightId, $guests, $flight_price) {
    global $db;
    try {
        $totalPrice = $guests * $flight_price;

        $stmt = $db->prepare("INSERT INTO flight_booking (user_id, flight_id, guests, price)
                              VALUES (?, ?, ?, ?)");
        $stmt->execute([$userId, $flightId, $guests, $totalPrice]);

        return $db->lastInsertId();
    } catch (PDOException $e) {
        die("Erreur lors de la réservation du vol : " . $e->getMessage());
    }
}

function deleteFlightBooking($flight_bookingId, $userId) {
    global $db;
    try {
        $stmt = $db->prepare("DELETE FROM flight_booking WHERE id = ? AND user_id = ?");
        $stmt->execute([$flight_bookingId, $userId]);

        return true;
    } catch (PDOException $e) {
        die("Erreur lors de la suppression du vol : " . $e->getMessage());
    }
}


// ACTIVITÉS
function addActivityBooking($userId, $activityId, $timeslotId, $guests, $price) {
    global $db;

    $stmt = $db->prepare("
        INSERT INTO activity_booking (user_id, activity_id, timeslot_id, guests, price)
        VALUES (:user_id, :activity_id, :timeslot_id, :guests, :price)
    ");
    $stmt->execute([
        ':user_id' => $userId,
        ':activity_id' => $activityId,
        ':timeslot_id' => $timeslotId,
        ':guests' => $guests,
        ':price' => $price
    ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getActivityBookingsByUser($userId) {
    global $db;

    $stmt = $db->prepare("
        SELECT activity_booking.*, activity.activity_name, timeslot.start_time
        FROM activity_booking
        JOIN activity ON activity_booking.activity_id = activity.activity_id
        JOIN timeslot ON activity_booking.timeslot_id = timeslot.timeslot_id
        WHERE activity_booking.user_id = :user_id
    ");
    $stmt->execute([':user_id' => $userId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function deleteActivityBooking($activityBookingId, $userId) {
    global $db;
    try {
        $stmt = $db->prepare("DELETE FROM activity_booking WHERE id = ? AND user_id = ?");
        $stmt->execute([$activityBookingId, $userId]);

        return true;
    } catch (PDOException $e) {
        die("Erreur lors de la suppression de l'activité : " . $e->getMessage());
    }
}