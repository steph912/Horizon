<?php 

    
    // Je récupère les données du POST 
    $email = $_POST['email'];  
    $password = $_POST['password'];



    // J'ouvre une connexion via la BBD
    require_once __DIR__.'/connection_db.php';

    
    $sql = "SELECT * FROM users WHERE email = :email AND password = :password";
    $query = $db->prepare($sql);
    $query->execute(array(":email" => $email,":password" => $password ));

    if ($query-> rowcount() >0) {
        header("Location: ../views/accueil_view.php");
        exit;
    } else {
        header("Location: ../views/connection.php?erreur=1");
    }
    



?>