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
    $sql = "SELECT f.*
    FROM flight AS f
    JOIN city   c1 ON c1.city_id = f.city_depart_id
    JOIN city   c2 ON c2.city_id = f.city_arrive_id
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

function findHotel($ville, $type, $etoiles)
{
    global $db;
    $sql = "SELECT * FROM hotel 
            WHERE city_id = :ville 
              AND hotel_type = :type 
              AND hotel_rating = :etoiles";
    $query = $db->prepare($sql);
    $query->execute([
        ':ville' => $ville,
        ':type' => $type,
        ':etoiles' => $etoiles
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
    $sql = "SELECT a.activity_id AS activity_id, a.activity_name AS activity_name, a.description AS activity_description, th.theme_name AS theme, a.is_reservable AS reservable, c.city_name AS city FROM activity a
    INNER JOIN activity_theme acth 
    ON a.activity_id = acth.activity_id
    INNER JOIN theme th 
    ON th.theme_id = acth.theme_id
    INNER JOIN city c
    ON c.city_id = a.city_id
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

