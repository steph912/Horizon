<?php
session_start();
require_once __DIR__ . '/../models/activity_model.php';

$city_id = $_GET['city_id'] ?? null;
$theme_id = $_GET['theme_id'] ?? null;

$themes = [];
$activities = [];

if ($city_id) {

    $themes = getThemesInCity($city_id);

    if ($theme_id) {
        $activities = getActivitiesByTheme($city_id, $theme_id);
    } else {
        $activities = getActivitiesInCity($city_id);
    }
}

foreach ($activities as &$activity) {
    $activity['main_image'] = getMainActivityImage($activity['activity_id']);
}
unset($activity);

require_once __DIR__ . '/../views/activity_results_view.php';
