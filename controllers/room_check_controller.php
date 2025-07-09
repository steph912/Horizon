<?php
session_start();
require_once __DIR__ . '/../models/hotel_model.php';

if (!isset($_GET['id'])) {
    echo "Erreur : Hôtel non spécifié.";
    exit;
}
$hotel_id = $_GET['id'];
$guests = $_SESSION['guests'];

$checkin = $_SESSION['checkin_db'] ?? date('Y-m-d');
$checkout = $_SESSION['checkout_db'] ?? date('Y-m-d');

//utilise DateTime pour faire un calcul entre les jours
$date1 = new DateTime($checkin);
$date2 = new DateTime($checkout);
$_SESSION['total_night'] = $date1->diff($date2)->days;
$total_night = $_SESSION['total_night'];

$rooms = getAvailableRooms($hotel_id, $checkin, $checkout);
$combinations = generateRoomCombinations($rooms, $guests);

require_once __DIR__ . '/../views/room_check_view.php';
