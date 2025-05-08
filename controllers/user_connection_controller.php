
<?php

    
    // Je récupère les données du POST 
    $email = $_POST['email'];  
    $password = $_POST['password'];

    // J'ouvre une connexion via la BBD
    require_once __DIR__.'/../models/connection_db_model.php';
    
    require_once __DIR__.'/../models/user_model.php';

    $user = checkUser($email, $password);
   
    if ($user){
        session_start();
        $_SESSION['user'] = $user;
        require_once __DIR__.'/../views/home_view.php';
    } else{
        $error = "Le mot de passe ou l'email est incorrect !";
        require_once __DIR__.'/../views/user_connection_view.php';
    }

?>
