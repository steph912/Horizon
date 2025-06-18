<?php
require_once __DIR__ . "/connection_db_model.php";

function checkCompany($email, $password) {
    global $db;

    $sql = "SELECT * FROM companies WHERE email_company = :email";
    $query = $db->prepare($sql);
    $query->execute([':email' => $email]);

    $company = $query->fetch(PDO::FETCH_ASSOC);

    // Comparaison directe (pas sécurisée)
    if ($company && $password === $company['password_company']) {
        return $company;
    } else {
        return false;
    }
}
