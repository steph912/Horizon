<?php
$db = new PDO("mysql:host=localhost;dbname=horizon", $db_user, $db_password);

require_once __DIR__.'/../models/circuit_models.php';

function getAllCities(){
    global $db;
    $sql = "SELECT * FROM city ORDER BY city_name";
    $query = $db->prepare($sql);
    $query->execute();
    return $query->fetchAll();
}