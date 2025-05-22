<?php
session_start();
require_once __DIR__ . '/../models/hotel_model.php';

if (!isset($_SESSION['total_night'])) {
    die("Erreur : le nombre de nuits n'est pas envoyé");
}

$totalNights = (int) $_SESSION['total_night'];

$allRooms = getAllRooms();
//prépare arrays vide pour stocker les infos de rooms
$selectedRoomNames = [];
$selectedRoomQtys = [];
$selectedRoomIds = [];
$selectedRoomPrice = [];
//total cost of all selected rooms
$grandTotal = 0;

//boucle sur toutes les données envoyées par POST
foreach ($_POST as $key => $value) {
    if (preg_match('/^room(\d+)$/', $key, $matches)) {
        // -> commence par "room" + un ou plusieurs chiffres + fin
        // (\d+) -> capture le chiffre après "room"
        //exemple: preg_match('/^room(\d+)$/', 'room2', $matches);
        //$matches serait un array avec ce output :
        //(
        //   [0] => room2    // full match
        //   [1] => 2       // chiffre
        //)

        $roomId = (int)$matches[1]; //prends le chiffre avec l'index 1
        $roomQty = (int)$value;

        if ($roomQty > 0 && isset($allRooms[$roomId])) {
            $room = $allRooms[$roomId];
            $roomPrice = $room['room_price'];
            //prix total de la chambre selectionnée (nights * combien de chambre par type * prix de ce type)
            $subtotal = $roomQty * $roomPrice * $totalNights;

            $selectedRoomIds[] = $roomId;
            $selectedRoomNames[] = $room['room_name'];
            $selectedRoomQtys[] = $roomQty;
            $selectedRoomPrice[] = $roomPrice;

            $grandTotal += $subtotal;
        }
    }
}

$_SESSION['room_id'] = $selectedRoomIds;
$_SESSION['room_name'] = $selectedRoomNames;
$_SESSION['room_qty'] = $selectedRoomQtys;
$_SESSION['room_price'] = $selectedRoomPrice;
$_SESSION['total_amount'] = $grandTotal;

require_once __DIR__ . '/../views/room_book_view.php';
