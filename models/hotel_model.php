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

function searchHotels($keyword, $place, $sort){
    global $db;
    $sql = "SELECT hotel.*
            FROM hotel
            JOIN city ON hotel.city_id = city.city_id
            WHERE 1=1"; //query reste true même s'il n'y a pas de filtres -> afficher tout (?) 
            //à voir s'il faut mettre une limite pour la liste s'il affiche tout

    // une liste vide pour stocker les queries en fonction de filtres
    $params = [];

    //code using mysqli_real_escape_string 
    // if (!empty($keyword)){
    //     $keyword_val = mysqli_real_escape_string($db, '%' . $keyword . '%');
    //     $sql .= "AND hotel.hotel_name LIKE '$keyword_val' OR hotel.hotel_description LIKE '$keyword_val' ";
    // }

    if (!empty($keyword)) {
        $sql .= " AND (hotel.hotel_name LIKE :keyword OR hotel.hotel_description LIKE :keyword)";
        $params[':keyword'] = '%' . $keyword . '%';  
    }

    if (!empty($place)) {
        $sql .= " AND city.city_name LIKE :place";
        $params[':place'] = '%' . $place . '%'; 
    }

    //ORDER BY
    $sorts = [
        'prix_asc'   => 'hotel.hotel_price ASC',
        'prix_desc'  => 'hotel.hotel_price DESC',
        'étoiles'    => 'hotel.hotel_category DESC',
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