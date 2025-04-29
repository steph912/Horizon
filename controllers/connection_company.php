<?php
session_start();
require_once __DIR__ . '/../models/db_models_company.php';

if (isset($_POST['company_name'], $_POST['siret'], $_POST['email_company'], $_POST['password_company'])) {
    $name = trim($_POST['company_name']);
    $siret = trim($_POST['siret']);
    $email = trim($_POST['email_company']);
    $password = trim($_POST['password_company']);

    $company = getCompanyByFullCredentials($pdo, $name, $siret, $email, $password);

    if ($company) {
        $_SESSION['company_id'] = $company['id'];
        $_SESSION['company_name'] = $company['company_name'];
        header("Location: ../views/page_index_company.php");
        exit;
    } else {
        header("Location: ../views/connection_company_view.html?error=1");
        exit;
    }
} else {
    header("Location: ../views/company_connection_view.html?error=1");
    exit;
}

