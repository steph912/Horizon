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
        $sql .= " AND city.city_name LIKE :place";
        $params[':place'] = '%' . $place . '%'; 
    }

    if (!empty($checkin) && !empty($checkout)) {
        $sql .= "
            AND hotel.hotel_id IN (
                SELECT room.hotel_id
                FROM room
                LEFT JOIN (
                    SELECT roombook.room_id, COUNT(*) as booked_rooms
                    FROM roombook
                    JOIN booking ON roombook.booking_id = booking.booking_id
                    WHERE NOT (
                        booking.checkout_date <= :checkin OR booking.checkin_date >= :checkout
                    )
                    GROUP BY roombook.room_id
                ) AS booked ON booked.room_id = room.room_id
                GROUP BY room.hotel_id
                HAVING SUM((room.total_room - IFNULL(booked.booked_rooms, 0)) * room.room_occupancy) >= :guests
            )
        ";
        
        $params[':checkin'] = $checkin;
        $params[':checkout'] = $checkout;
        $params[':guests'] = $guests;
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
            room.room_id,
            room.hotel_id,
            room.room_name,
            room.room_description,
            room.room_price,
            room.room_occupancy,
            room.total_room,
            (room.total_room - IFNULL(booked.count, 0)) AS available_rooms
        FROM room 
        LEFT JOIN ( 
            SELECT roombook.room_id, COUNT(roombook.room_id) AS count
            FROM roombook 
            INNER JOIN booking booking ON roombook.booking_id = booking.booking_id
            WHERE NOT (
                booking.checkout_date <= :checkinDate 
                OR 
                booking.checkin_date >= :checkoutDate
            )
            GROUP BY roombook.room_id
        ) 
            AS booked ON room.room_id = booked.room_id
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

function getAllRoomsById(){
    global $db;
    $query = $db->prepare("SELECT * FROM room");
    $query->execute();
    $rooms = $query->fetchAll(PDO::FETCH_ASSOC);

    $roomMap = [];
    foreach ($rooms as $room) {
        $roomMap[$room['room_id']] = $room;
    }
    return $roomMap;
}
