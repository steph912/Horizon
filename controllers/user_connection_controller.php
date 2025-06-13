
<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'], $_POST['password'])) {
    $email = $_POST['email'];  
    $password = $_POST['password'];

    require_once __DIR__ . '/../models/connection_db_model.php';
    require_once __DIR__ . '/../models/user_model.php';

    $user = checkUser($email, $password);

    if ($user) {
        session_start();
        $_SESSION['user'] = $user;
        require_once __DIR__ . '/../views/home_view.php';
    } else {
        $error = "Le mot de passe ou l'email est incorrect !";
        require_once __DIR__ . '/../views/user_connection_view.php';
    }
} else {
    // Show login form if GET request or missing fields
    require_once __DIR__ . '/../views/user_connection_view.php';
}

