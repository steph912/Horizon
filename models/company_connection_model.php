<?php 

// Je récupère les données du POST 
$email = $_POST['email_company'];  
$password = $_POST['password_company'];

// J'ouvre une connexion via la BDD
require_once __DIR__.'/company_connection_db.php';

$sql = "SELECT * FROM companies WHERE email_company = :email AND password_company = :password";
$query = $db->prepare($sql);
$query->execute(array(":email" => $email, ":password" => $password));

if ($query->rowCount() > 0) {
    echo "page de gestion d'offre";
    //header("Location: ../views/company_index_view.php");
} else {
    header("Location: ../views/company_connection_view.php?erreur=1");
}
?>

