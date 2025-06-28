<?php
session_start();
require_once __DIR__ . '/../models/hotel_model.php';

$keyword = $_GET['keyword'] ?? '';
$place   = $_GET['place'] ?? '';
$sort    = $_GET['sort'] ?? '';

if (!empty($_GET['checkin']) && !empty($_GET['checkout']) && !empty($_GET['guests'])) {
    // date format for display
    $_SESSION['checkin_date'] = date('d-m-Y', strtotime($_GET['checkin']));
    $_SESSION['checkout_date'] = date('d-m-Y', strtotime($_GET['checkout']));

    //date format for sql queries use
    $_SESSION['checkin_db'] = date('Y-m-d', strtotime($_GET['checkin']));
    $_SESSION['checkout_db'] = date('Y-m-d', strtotime($_GET['checkout']));
    
    $_SESSION['guests'] = (int)$_GET['guests'];
}

$checkin = $_SESSION['checkin_db'] ?? date('Y-m-d');
$checkout = $_SESSION['checkout_db'] ?? date('Y-m-d');
$guests = $_SESSION['guests'];

//prendre toutes les infos et les passer dans la fonction searchHotels
$results = searchHotels($keyword, $place, $sort, $checkin, $checkout, $guests);

// Ajoute l'image principale à chaque hôtel
foreach ($results as &$hotel) {
    $hotel['hotel_image'] = getMainHotelImage($hotel['hotel_id']);
}
unset($hotel);

require_once __DIR__ . '/../views/hotel_results_view.php';

