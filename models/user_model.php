<?php

require_once __DIR__."/connection_db.php";

//Add user into db
function createUser($prenom, $nom, $email, $password){
    global $db;

    $sql = "INSERT INTO `users` (prenom, nom, email, password)
    VALUES (:prenom, :nom, :email, :password);";
    
    $query = $db->prepare($sql);
    return $query->execute(array(
        ':prenom' => $prenom,
        ':nom' => $nom,
        ':email' => $email,
        ':password' => password_hash($password, PASSWORD_DEFAULT)
    ));
};