<?php



    
    // Je récupère les données du POST 
    $email = $_POST['email'];  
    $password = $_POST['password'];



    // J'ouvre une connexion via la BBD
    require_once __DIR__.'/../models/connection_db_model.php';

    
    $sql = "SELECT * FROM users WHERE email = :email AND password = :password";
    $query = $db->prepare($sql);
    $query->execute(array(":email" => $email,":password" => $password ));

    if ($query-> rowcount() >0) {
        echo "Redirige vers la page home";
    } else {
        header("Location: ../views/user_connection_view.php");
    }
    


?>