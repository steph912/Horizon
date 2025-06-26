<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email_company'], $_POST['password_company'])) {
    $email = $_POST['email_company'];
    $password = $_POST['password_company'];

    require_once __DIR__ . '/../models/company_connection_model.php';

    $company = checkCompany($email, $password);

    if ($company) {
        session_start();
        $_SESSION['company_name'] = $company['company_name'];
        $_SESSION['company_id'] = $company['id']; // utile pour d'autres opérations
        require_once __DIR__ . '/../views/company_index_view.php';
    } else {
        $error = "Le mot de passe ou l'email est incorrect !";
        require_once __DIR__ . '/../views/company_connection_view.php';
    }
} else {
    // Affiche le formulaire de connexion si GET ou champs manquants
    require_once __DIR__ . '/../views/company_connection_view.php';
}
