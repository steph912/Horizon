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

//get le nombre de chambres réservées (roombook) pour chaque room_id
function getRoombookingSubquery(){
    return " 
    SELECT roombook.room_id, COUNT(*) AS count
    FROM roombook
    JOIN booking ON roombook.booking_id = booking.booking_id
    WHERE NOT (
    booking.checkout_date <= :checkinDate
    OR booking.checkin_date >= :checkoutDate
    )
    GROUP BY roombook.room_id 
    ";
}

function searchHotels($keyword, $place, $sort, $checkin, $checkout, $guests){
    global $db;
    $sql = "SELECT hotel.*
            FROM hotel
            JOIN city ON hotel.city_id = city.city_id
            WHERE 1=1"; //query reste true même s'il n'y a pas de filtres -> afficher tout (?) 
            //à voir s'il faut mettre une limite pour la liste s'il affiche tout

    // une liste vide pour stocker les queries en fonction de filtres
    $params = [];

    if (!empty($keyword)) {
        $sql .= " AND (hotel.hotel_name LIKE :keyword OR hotel.hotel_description LIKE :keyword)";
        $params[':keyword'] = '%' . $keyword . '%';  
    }

    if (!empty($place)) {
    $sql .= " AND LOWER(city.city_name) LIKE :place";
    $params[':place'] = strtolower($place) . '%';
}


    // if (!empty($checkin) && !empty($checkout)) {
    //     $getbookingSubquery = getRoombookingSubquery();

    //     $sql .= "
    //         AND hotel.hotel_id IN (
    //             SELECT room.hotel_id
    //             FROM room
    //             LEFT JOIN (
    //                 $getbookingSubquery
    //             ) AS booked ON booked.room_id = room.room_id
    //             GROUP BY room.hotel_id
    //             HAVING SUM((room.total_room - IFNULL(booked.count, 0)) * room.room_occupancy) >= :guests
    //         )
    //     ";
        
    //     $params[':checkinDate'] = $checkin;
    //     $params[':checkoutDate'] = $checkout;
    //     $params[':guests'] = $guests;
    // }
if (!empty($checkin) && !empty($checkout) && !empty($guests)) {
    //     $sql .= "
    //   AND hotel.hotel_id IN (
    //         SELECT available_rooms.hotel_id
    //         FROM (
    //             SELECT r.hotel_id, 
    //                    SUM((r.total_room - IFNULL(b.booked_count, 0)) * r.room_occupancy) AS available_capacity
    //             FROM room r
    //             LEFT JOIN (
    //                 SELECT roombook.room_id, COUNT(*) AS booked_count
    //                 FROM roombook
    //                 JOIN booking ON roombook.booking_id = booking.booking_id
    //                 WHERE NOT (
    //                     booking.checkout_date <= :checkinDate
    //                     OR booking.checkin_date >= :checkoutDate
    //                 )
    //                 GROUP BY roombook.room_id
    //             ) AS b ON b.room_id = r.room_id
    //             GROUP BY r.hotel_id
    //         ) AS available_rooms
    //         WHERE available_rooms.available_capacity >= :guests
    //     )";

    //     $params[':checkinDate'] = $checkin;
    //     $params[':checkoutDate'] = $checkout;
    //     $params[':guests'] = $guests;
    }
    //ORDER BY
    $sorts = [
        'prix_asc'   => 'hotel.hotel_price ASC',
        'prix_desc'  => 'hotel.hotel_price DESC',
        'étoiles'    => 'hotel.hotel_rating DESC',
    ];

    if (isset($sorts[$sort])) {
        $sql .= " ORDER BY " . $sorts[$sort];
    } else {
        $sql .= " ORDER BY hotel.hotel_price ASC";  
    }

    echo $sql;
    print_r($params);
    $query = $db->prepare($sql);
    $query->execute($params);
    var_dump($query->rowCount());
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
    
    $getbookingSubquery = getRoombookingSubquery();

    //récupérer les données de chambres disponibles pour un hôtel selectionné
    $query = "
        SELECT room.room_id, room.hotel_id, room.room_name, room.room_description, room.room_price, room.room_occupancy, room.total_room,
            (room.total_room - IFNULL(booked.count, 0)) AS available_rooms
            # -> envoie book.count if exists, sinon treat count as 0

        FROM room 
        LEFT JOIN ( 
            # sous-requête -> compte les bookings par chambre en gardant aussi les chambres sans booking
            $getbookingSubquery
        ) AS booked ON room.room_id = booked.room_id
        WHERE room.hotel_id = :hotelId
        HAVING available_rooms > 0
    ";

    $query = $db->prepare($query);
    $query->bindParam(':hotelId', $hotel_id, PDO::PARAM_INT);
    $query->bindParam(':checkinDate', $checkin);
    $query->bindParam(':checkoutDate', $checkout);
    $query->execute();

    return $query->fetchAll(PDO::FETCH_ASSOC);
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

