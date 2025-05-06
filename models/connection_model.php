<?php 

    
    // Je récupère les données du POST 
    $email = $_POST['email'];  
    $password = $_POST['password'];



    // J'ouvre une connexion via la BBD
    require_once __DIR__.'/connection_db.php';

    require_once __DIR__.'/user_model.php';

    $query = checkUser($email, $password);

    $_SESSION['id'] = $query['id'];
    
    if ($query-> rowcount() >0) {
        echo "Redirige vers la page home";
    } else {
        header("Location: ../views/connection.php?erreur=1");
    }
    



?>