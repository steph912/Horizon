<?php
require_once __DIR__ . '/../models/hotel_model.php';

$keyword = $_GET['keyword'] ?? '';
$place   = $_GET['place'] ?? '';
$sort    = $_GET['sort'] ?? '';

$results = searchHotels($keyword, $place, $sort);

require_once __DIR__ . '/../views/hotel_results_view.php';

