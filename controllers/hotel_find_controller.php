<?php
session_start();
require_once __DIR__ . '/../models/hotel_model.php';

$cities = getAllCities();
$hotels = getAllHotels();
$types = getAllHotelTypes();

require_once __DIR__ . '/../views/hotel_find_view.php';
