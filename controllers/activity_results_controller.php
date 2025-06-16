<?php

session_start();
require_once __DIR__ . '/../models/activity_model.php';
require_once __DIR__ . '/../models/hotel_model.php';

$cities = getAllCities();

require_once __DIR__ . '/../views/activity_find_view.php';