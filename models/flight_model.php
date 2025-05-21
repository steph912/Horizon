<?php

require_once 'connection_db.php';

//afficher un menu de villes pour recommander aux users les villes disponible (?)
function getAllCities(){
    global $db;
    $sql = "
            SELECT city.*, country.country_name 
            FROM city 
            JOIN country ON city.country_id = country.country_id
            ORDER BY city_name";
    $query = $db->prepare($sql);
    $query->execute();
    return $query->fetchAll();
}

