<?php
    
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

require_once '../models/circuit_model.php';

//echo json_encode($_SESSION, JSON_PRETTY_PRINT);

$user_id = $_SESSION['user']['id'] ?? null;

$circuit_name = $_SESSION['circuit_name'] ?? '';

// Retourne ID circuit avec lastinsertID()
$circuit_id = insertCircuit( $circuit_name);

$step = 0;

foreach ($_SESSION['offre_1'] as $vols) {
    foreach ((array)$vols as $vol) {
        echo json_encode($vol, JSON_PRETTY_PRINT);
        $activity_id = $vol['activity_id'] ?? null;
        $booking_id = $vol['booking_id'] ?? null;
        $flight_id = $vol['flight_id'] ?? null;
        echo "aaaaaaaaaaaaa";
        echo $flight_id;
        $step = $vol['step'] ?? 0; 
        insertCircuitDetails($circuit_id, $user_id, $activity_id, $booking_id, $flight_id, $step);
        $step++;
    }
}



?>