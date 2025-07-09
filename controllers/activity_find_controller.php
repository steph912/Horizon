<?php
session_start();
require_once __DIR__ . '/../models/hotel_model.php';
require_once __DIR__ . '/../models/activity_model.php';


$cities = getAllCities();
$activities = getRandomActivities();

foreach ($activities as &$activity) {
    $activity['main_image'] = getMainActivityImage($activity['activity_id']);
}
unset($activity);

require_once __DIR__ . '/../views/activity_find_view.php';