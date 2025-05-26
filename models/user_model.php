<?php

//connect to BDD
require_once __DIR__ . "/connection_db_model.php";

//Add user into db
function createUser($prenom, $nom, $email, $password)
{
    global $db;

    $sql = "INSERT INTO users (prenom, nom, email, password)
    VALUES (:prenom, :nom, :email, :password);";

    $query = $db->prepare($sql);
    return $query->execute(array(
        ':prenom' => $prenom,
        ':nom' => $nom,
        ':email' => $email,
        ':password' => password_hash($password, PASSWORD_DEFAULT)
    ));
};


// Check if user email and password are correct


function checkUser($email, $password) {
    global $db;

    $sql = "SELECT * FROM users WHERE email = :email";
    $query = $db->prepare($sql);
    $query->execute([':email' => $email]);

    //Resultat de ma requete 
    //Stock dans le tableau 

    $user = $query->fetch(PDO::FETCH_ASSOC);

    
    if ($user && password_verify($password, $user['password'])) {
        return $user; 
    }else {
        return false; 
    }
}

function checkCompany($email, $password) {
    global $db;

    $sql = "SELECT * FROM companies WHERE email_company = ? AND password_company = ?";
    $query = $db->prepare($sql);
    $query->execute([$email, $password]);

    if ($query->rowCount() > 0) {
        return $query->fetch(PDO::FETCH_ASSOC);
    }
    return false;
}
