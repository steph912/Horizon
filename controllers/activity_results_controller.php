<?php
session_start();
require_once __DIR__ . '/../models/activity_model.php';

$city   = $_GET['city'] ?? '';

$activities = getActivitiesInCity($city);

require_once __DIR__ . '/../views/activity_results_view.php';

