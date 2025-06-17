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
$person = $_SESSION['circuit_participant'] ?? '';



// Retourne ID circuit avec lastinsertID()
$circuit_id = insertCircuit( $circuit_name);

$step = 0;
// echo json_encode($_SESSION, JSON_PRETTY_PRINT);

//echo json_encode($_SESSION["current_destination"], JSON_PRETTY_PRINT);

$circuit = $_SESSION['current_destination'] ?? [];

echo "CIRCUIT:";
echo json_encode($circuit);
echo "<br>";
echo "<br>";
echo "<br>";
echo "<br>";
 


// echo json_encode($circuit);

$sejour = $_SESSION['current_destination']['sejours'] ?? [];
echo "SEJOUR:";
echo json_encode($sejour);


// foreach ($_SESSION['offre_1'] as $vols) {
//     foreach ((array)$vols as $vol) {
//         $activity_id = $vol['activity_id'] ?? null;
//         $booking_id = $vol['booking_id'] ?? null;
//         $flight_id = $vol['flight_id'] ?? null;

//         $step = $vol['step'] ?? 0; 
//         insertCircuitDetails($circuit_id, $user_id, $activity_id, $booking_id, $flight_id, $step);
//         $step++;
//     }
// }



?>