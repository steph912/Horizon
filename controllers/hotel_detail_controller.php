<?php
session_start();
require_once __DIR__ . '/../models/hotel_model.php';

if (!isset($_GET['id'])) {
    echo "Hôtel introuvable.";
    exit;
}
$id = $_GET['id'];
$hotel = getHotelById($id);

$hotel = getHotelById($_GET['id']);
$hotel_images = getHotelImages($hotel['hotel_id']);

require_once __DIR__ . '/../views/hotel_detail_view.php';


