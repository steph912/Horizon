<?php
session_start();
require_once __DIR__ . '/../models/booking_model.php';

if (!isset($_SESSION['user']) || !isset($_SESSION['user']['id'])) {
    header('Location: ../controllers/user_connection_controller.php');
    exit;
}

$userId = $_SESSION['user']['id'];

// Handle deletion request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_booking_id'])) {
    $bookingId = $_POST['delete_booking_id'];
    deleteBooking($bookingId, $userId);
    header('Location: ../controllers/booking_controller.php');
    exit;
}

// Handle deletion request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_flight_booking_id'])) {
    $flight_bookingId = $_POST['delete_flight_booking_id'];
    deleteFlightBooking($flight_bookingId, $userId);
    header('Location: ../controllers/booking_controller.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_activity_booking_id'])) {
    $activity_bookingId = $_POST['delete_activity_booking_id'];
    deleteActivityBooking($activity_bookingId, $userId);
    header('Location: ../controllers/booking_controller.php');
    exit;
}


// Handle new booking submission
if (isset($_POST['submit_hotel'])) {
    $checkin = $_POST['checkin_date'] ?? null;
    $checkout = $_POST['checkout_date'] ?? null;
    $guests = $_POST['guests'] ?? 0;
    $amount = $_SESSION['total_amount'] ?? 0;
    $nights = $_POST['total_night'] ?? 1;
    $roomIds = $_POST['room_id'] ?? [];
    $roomQtys = $_POST['room_qty'] ?? [];

    addBooking($userId, $checkin, $checkout, $guests, $nights, $amount, $roomIds, $roomQtys);
    header('Location: ../controllers/booking_controller.php');
    exit;
} 

if (isset($_POST['submit_flight'])) {
    $flightIds = $_POST['flight_id'];
    $flightPrices = $_POST['flight_price'];
    $guests = $_POST['guests'];

    foreach ($flightIds as $index => $flightId) {
        $price = $flightPrices[$index];
        addFlightBooking($userId, $flightId, $guests, $price);
    }
    header('Location: ../controllers/booking_controller.php');
    exit;
}

if (isset($_POST['submit_activity'])) {
    $selectedIndex = $_POST['selected_index'];
    $activityId = (int) $_POST['activity_id'][$selectedIndex];
    $timeslotId = (int) $_POST['timeslot_id'][$selectedIndex];
    $price = (int) $_POST['price'][$selectedIndex];
    $guests = (int) $_POST['guests'];

    addActivityBooking($userId, $activityId, $timeslotId, $guests, $price);

    header('Location: ../controllers/booking_controller.php');
    exit;
}



// Load bookings for display
$bookings = getBookingsByUser($userId);
$flightBookings = getFlightBookingByUser($userId);
$activityBookings = getActivityBookingsByUser($userId);



require_once __DIR__ . '/../views/booking_view.php';
