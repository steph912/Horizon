<?php

require_once __DIR__."/connection_db.php"; // Ajoute cette ligne

function getAllCities(){
    global $db;
    $sql = "SELECT * FROM city ORDER BY city_name";
    $query = $db->prepare($sql);
    $query->execute();
    return $query->fetchAll();
}
