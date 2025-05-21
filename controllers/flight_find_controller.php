<?php
session_start();
require_once __DIR__ . '/../models/flight_model.php';

$cities = getAllCities();

require_once __DIR__ . '/../views/flight_find_view.php';
