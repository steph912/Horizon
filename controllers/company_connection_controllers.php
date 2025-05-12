<?php 

// Je récupère les données du POST 
$email = $_POST['email_company'];  
$password = $_POST['password_company'];

// J'ouvre une connexion via la BDD
require_once __DIR__.'/../models/user_model.php';

$company = checkCompany($email, $password);


if ($company) {
    session_start();
    $_SESSION['company_name'] = $company['company_name'] ;  
    header("Location: ../views/company_index_view.php");
} else {
    $error = "Les données saisient sont incorrectes...";
    header("Location: ../views/company_connection_view.php");
}
?>
