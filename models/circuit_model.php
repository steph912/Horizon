<?php
require_once 'connection_db.php';

function getAllCities()
{
    global $db;
    $sql = "SELECT * FROM city ORDER BY city_name";
    $query = $db->prepare($sql);
    $query->execute();
    return $query->fetchAll();
}

function findFlight($ville_depart, $ville_arrivee, $date_depart)
{
    global $db;
    $sql = "SELECT f.*, c1.city_name AS city_depart , c2.city_name AS city_arrival, a1.airport_name AS airport_depart, a2.airport_name AS airport_arrival from flight AS f
INNER JOIN city AS c1 
ON c1.city_id = f.city_depart_id
INNER JOIN city AS c2
ON c2.city_id = f.city_arrive_id
INNER JOIN airport AS a1 
ON a1.airport_id = f.airport_depart_id
INNER JOIN airport AS a2
ON a2.airport_id = f.airport_arrive_id
WHERE c1.city_name = :depart 
AND c2.city_name = :arrivee
    AND DATE(f.flight_depart_time) = :date
    ORDER BY RAND()  
    LIMIT 1";
    $query = $db->prepare($sql);
    $query->execute([
        ':depart' => $ville_depart,
        ':arrivee' => $ville_arrivee,
        ':date' => $date_depart
    ]);
    return $query->fetchAll(PDO::FETCH_ASSOC);
}

function findHotel($city, $hotel_type, $guest, $check_in, $check_out)
{
    global $db;
    $sql = "SELECT *
    FROM (
    SELECT 
        room.room_id,
        room.room_name,
        room.room_description,
        room.room_price,
        room.room_occupancy,
        room.total_room,
        (room.total_room - IFNULL(booked.count, 0)) AS available_rooms,

        hotel.hotel_id AS hotel_id,
        hotel.hotel_name,
        hotel.hotel_type,
        hotel.hotel_availability,
        hotel.hotel_capacity,
        hotel.hotel_rating,
        hotel.hotel_description AS hotel_desc,

        city.city_name
    FROM hotel
    JOIN city ON hotel.city_id = city.city_id
    JOIN room ON hotel.hotel_id = room.hotel_id
    LEFT JOIN (
        SELECT roombook.room_id, COUNT(*) AS count
        FROM roombook
        JOIN hotel_booking ON roombook.booking_id = hotel_booking.booking_id
        WHERE NOT (
            hotel_booking.checkout_date <= :check_out
            OR hotel_booking.checkin_date >= :check_in
        )
        GROUP BY roombook.room_id
        ) AS booked ON room.room_id = booked.room_id
        WHERE 
        hotel.hotel_availability = TRUE
        AND LOWER(hotel.hotel_type) = :hotel_type
        AND LOWER(city.city_name) = :city
        AND (room.total_room - IFNULL(booked.count, 0)) > 0
        AND room.room_occupancy >= :guest
        ) AS available_rooms
        ORDER BY RAND()
        LIMIT 1;";
    $query = $db->prepare($sql);
    $query->execute([
        ':city' => $city,
        ':hotel_type' => $hotel_type,
        ':guest' => $guest,
        ':check_in' => $check_in,
        ':check_out' => $check_out
    ]);
    return $query->fetchAll();
}

function getThemeIdByName($theme_name)
{
    global $db;
    $sql = "SELECT theme_id FROM theme WHERE theme_name = :name";
    $query = $db->prepare($sql);
    $query->execute([':name' => $theme_name]);
    $row = $query->fetch();
    return $row ? $row['theme_id'] : null;
}

function findActivities($ville, $theme)
{
    global $db;
    $sql = "SELECT a.activity_id AS activity_id, a.activity_name AS activity_name, a.description AS activity_description, th.theme_name AS theme, a.is_reservable AS reservable, c.city_name AS city, ts.*  
	FROM activity a
    INNER JOIN activity_theme acth 
    ON a.activity_id = acth.activity_id
    INNER JOIN theme th 
    ON th.theme_id = acth.theme_id
    INNER JOIN city c
    ON c.city_id = a.city_id
    INNER JOIN timeslot ts
    ON a.activity_id = ts.activity_id
    WHERE c.city_name = :ville
    AND th.theme_name = :theme
    AND a.availability = 1
    ORDER BY RAND() LIMIT 1;";
    $query = $db->prepare($sql);
    $query->execute([
        ':ville' => $ville,
        ':theme' => $theme
    ]);
    return $query->fetchAll();
}

function getCityNameById($id)
{
    global $db;
    $q = $db->prepare("SELECT city_name FROM city WHERE city_id = ?");
    $q->execute([$id]);
    $row = $q->fetch();
    return $row ? $row['city_name'] : $id;
}

function getFlightCompanyNameById($id)
{
    global $db;
    $q = $db->prepare("SELECT flight_company_name FROM flight_company WHERE flight_company_id = ?");
    $q->execute([$id]);
    $row = $q->fetch();
    return $row ? $row['flight_company_name'] : $id;
}

function getThemeNameById($id)
{
    global $db;
    $q = $db->prepare("SELECT theme_name FROM theme WHERE theme_id = ?");
    $q->execute([$id]);
    $row = $q->fetch();
    return $row ? $row['theme_name'] : $id;
}

function getCityIdByName($city_name, $cities)
{
    foreach ($cities as $city) {
        if ($city['city_name'] === $city_name)
            return $city['city_id'];
    }
    return null;
}

// Récupération des aéroports pour la vue JS
function getAllAirports()
{
    global $db;
    $sql = "SELECT * FROM airport";
    $query = $db->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_ASSOC);
}

function getAllActivities()
{
    global $db;
    $sql = "SELECT theme_name FROM theme ORDER BY theme_name";
    $query = $db->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_COLUMN);
}

function getAllHotelTypes()
{
    global $db;
    $sql = "SELECT DISTINCT hotel_type FROM hotel ORDER BY hotel_type";
    $query = $db->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_COLUMN);
}





