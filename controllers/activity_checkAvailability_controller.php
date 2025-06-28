<?php
session_start();
require_once __DIR__ . '/../models/activity_model.php';
$date = $_GET['date'];
$guests = (int) $_GET['guests'];
$activity_id = (int) $_GET['activity_id'];
$dayOfWeek = date('w', strtotime($date));

if (!isset($_GET['date'], $_GET['guests'], $_GET['activity_id'])) {
    echo "<p class='error'>Missing required parameters.</p>";
    exit;
}

$date = $_GET['date'];
$guests = (int) $_GET['guests'];
$activity_id = (int) $_GET['activity_id'];

$availableTimeslots = getAvailableTimeslots($activity_id, $date, $guests);

include __DIR__ . '/../views/activity_timeslot_results.php';