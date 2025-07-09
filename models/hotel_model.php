<?php
require_once 'connection_db.php';

//afficher un menu de villes pour recommander aux users les villes disponible (?)
function getAllCities(){
    global $db;
    $sql = "SELECT * FROM city ORDER BY city_name";
    $query = $db->prepare($sql);
    $query->execute();
    return $query->fetchAll();
}

//get all hotels available
function getAllHotels() {
    global $db;
    $sql = "SELECT * FROM hotel ORDER BY hotel_name";
    $query = $db->prepare($sql);
    $query->execute();
    return $query->fetchAll();
}

function getAllHotelTypes() {
    global $db;
    $sql = "SELECT DISTINCT hotel.hotel_type FROM hotel";
    $query = $db->prepare($sql);
    $query->execute();
    return $query->fetchAll();
}

//get le nombre de chambres réservées (roombook) pour chaque room_id
function getRoombookingSubquery(){
    return " 
    SELECT roombook.room_id, COUNT(*) AS count
    FROM roombook
    JOIN hotel_booking ON roombook.booking_id = hotel_booking.booking_id
    WHERE NOT (
    hotel_booking.checkout_date <= :checkinDate
    OR hotel_booking.checkin_date >= :checkoutDate
    )
    GROUP BY roombook.room_id 
    ";
}

function searchHotels($type, $place, $sort, $checkin, $checkout, $guests) {
    global $db;
    $sql = "
    SELECT DISTINCT hotel.*
    FROM hotel
    JOIN city ON hotel.city_id = city.city_id
    JOIN room ON hotel.hotel_id = room.hotel_id
    WHERE hotel.hotel_availability = TRUE
    ";

    // une liste vide pour stocker les queries en fonction de filtres
    $params = [];

    if (!empty($type)) {
        $sql .= " AND LOWER(hotel.hotel_type) LIKE :type";
        $params[':type'] = strtolower($type) . '%';
    }

    //conversion du nom de ville en minuscules strtolower pour une comparaison case insensitive
    if (!empty($place)) {
        $sql .= " AND LOWER(city.city_name) LIKE :place";
        $params[':place'] = strtolower($place) . '%';
    }

    if (!empty($checkin) && !empty($checkout)) {
        $sql .= "
        AND EXISTS (
            -- vérifie qu'il existe au moins une chambre non réservée entre les dates de checkin et checkout
            SELECT 1
            FROM room
            WHERE room.hotel_id = hotel.hotel_id
            AND room.room_id NOT IN (
                 -- exclut les chambres déjà réservées pendant la période spécifiée
                SELECT roombook.room_id
                FROM roombook
                JOIN hotel_booking ON roombook.booking_id = hotel_booking.booking_id
                WHERE NOT (
                    -- condition pour détecter les chevauchements de réservation :
                    hotel_booking.checkout_date <= :checkin OR
                    hotel_booking.checkin_date >= :checkout
                )
            )
        )
        ";
        $params[':checkin'] = $checkin;
        $params[':checkout'] = $checkout;
    }

    if (!empty($guests)) {
        $sql .= " AND hotel.hotel_capacity >= :guests";
        $params[':guests'] = $guests;
    }

    $sorts = [
        'prix_asc'  => 'hotel.hotel_price ASC',
        'prix_desc' => 'hotel.hotel_price DESC',
        'étoiles'   => 'hotel.hotel_rating DESC',
    ];

    $sql .= " ORDER BY " . ($sorts[$sort] ?? 'hotel.hotel_price ASC');

    $query = $db->prepare($sql);
    $query->execute($params);
    return $query->fetchAll(PDO::FETCH_ASSOC);
}


function getHotelById($id){
    global $db; 
    $sql = "SELECT hotel.*, city.city_name
            FROM hotel
            JOIN city ON city.city_id = hotel.city_id
            WHERE hotel.hotel_id = :id";
    $query = $db->prepare($sql);
    $query->execute([':id' => $id]);

    //using fetch not fetchAll to avoid creating unnecessary array of rows 
    //-> only one row needed in this situation
    return $query->fetch();
}


function getAvailableRooms($hotel_id, $checkin, $checkout) {
    global $db;

    $query = "
        SELECT 
            room.room_id, room.hotel_id, room.room_name,
            room.room_description, room.room_price, room.room_occupancy, room.total_room, 
            (room.total_room - IFNULL(booked.count, 0)) AS available_rooms
        FROM room 
        LEFT JOIN ( 
            SELECT roombook.room_id, COUNT(*) AS count
            FROM roombook
            JOIN hotel_booking ON roombook.booking_id = hotel_booking.booking_id
            WHERE NOT (
                hotel_booking.checkout_date <= :checkinDate
                OR hotel_booking.checkin_date >= :checkoutDate
            )
            GROUP BY roombook.room_id 
        ) AS booked ON room.room_id = booked.room_id
        WHERE room.hotel_id = :hotelId
        HAVING available_rooms > 0
        ORDER BY room.room_occupancy DESC
    ";

    $stmt = $db->prepare($query);
    $stmt->bindParam(':hotelId', $hotel_id, PDO::PARAM_INT);
    $stmt->bindParam(':checkinDate', $checkin);
    $stmt->bindParam(':checkoutDate', $checkout);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

//Fonction generateRoomCombinations génère toutes les combinaisons possibles de chambres disponibles dont 
// -> la capacité couvre au moins le nombre de personnes à loger, 
// -> retourne aussi celles qui ont le plus petit surplus de lits 
// pour donner aux utilisateurs plus de choix

function generateRoomCombinations($rooms, $guests) {
    $results = [];      //stocke les combinaisons de chambres 
    $roomOptions = [];  //liste de toutes les chambres valides/dispos

    //STEP 1: Expander la liste des chambres selon le nombre disponible
    foreach ($rooms as $room) {
        for ($i = 0; $i < $room['available_rooms']; $i++) {
            $roomOptions[] = $room;
        }
    }

    $total = count($roomOptions);
    $seen = [];
    //surplus ->  la différence entre la capacité totale des chambres sélectionnées et le nombre réel de personnes à héberger
    $minSurplus = null;

    //ALGORITHEME DU BITMASKING -> à expliquer
    //STEP 2: Parcourir toutes les combinaisons possibles avec du bitmasking
    for ($i = 1; $i < (1 << $total); $i++) {
        $combo = [];
        $guestSum = 0;
        for ($j = 0; $j < $total; $j++) {
            if ($i & (1 << $j)) {
                $combo[] = $roomOptions[$j];
                $guestSum += $roomOptions[$j]['room_occupancy'];
            }
        }

        //STEP 3: Vérifier si la capacité couvre le nombre de personnes demandé
        if ($guestSum >= $guests) {
            $surplus = $guestSum - $guests;
        
        //STEP 4: Garder les combinaisons avec le plus petit surplus
            if ($minSurplus === null || $surplus < $minSurplus) {
                $minSurplus = $surplus;
                $results = []; 
                $seen = [];
            }

        //STEP 5: Si le surplus = minimum -> stocker la combinaison
            if ($surplus == $minSurplus) {
                $grouped = [];
                foreach ($combo as $r) {
                    $id = $r['room_id'];
                    if (!isset($grouped[$id])) $grouped[$id] = ['room' => $r, 'count' => 0];
                    $grouped[$id]['count']++;
                }

                //générer une clé unique pour éviter les doublons
                $key = json_encode(array_map(fn($g) => [$g['room']['room_id'], $g['count']], $grouped));
                if (!isset($seen[$key])) {
                    $results[] = $grouped;
                    $seen[$key] = true;
                }
            }
        }
    }

    return $results; //les combinaisons valides avec surplus minimal
}

function getAllRooms(){
    global $db;
    $query = $db->prepare("SELECT * FROM room");
    $query->execute();
    $rooms = $query->fetchAll(PDO::FETCH_ASSOC);
    // example of output : 
    // [
    //     [ 'room_id' => 1, 'room_name' => 'Family', ... ],
    //     [ 'room_id' => 2, 'room_name' => 'Standard', ... ],
    // ]

    $roomMap = [];
    foreach ($rooms as $room) {
        $roomMap[$room['room_id']] = $room;
    }
    // example of output : 
    // [
    //     1 => [ 'room_id' => 1, 'room_name' => 'Family', ... ],
    //     2 => [ 'room_id' => 2, 'room_name' => 'Standard', ... ],
    // ]
    return $roomMap;
}

function getMainHotelImage($hotel_id) {
    global $db;
    $sql = "SELECT image_url FROM hotel_image WHERE hotel_id = :hotel_id AND is_main = TRUE LIMIT 1";
    $query = $db->prepare($sql);
    $query->execute([':hotel_id' => $hotel_id]);
    $result = $query->fetch(PDO::FETCH_ASSOC);
    return $result ? $result['image_url'] : null;
}

// Récupère toutes les images d'un hôtel
function getHotelImages($hotel_id) {
    global $db;
    $sql = "SELECT image_url, is_main FROM hotel_image WHERE hotel_id = :hotel_id";
    $query = $db->prepare($sql);
    $query->execute([':hotel_id' => $hotel_id]);
    return $query->fetchAll(PDO::FETCH_ASSOC);
}
