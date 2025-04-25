<?php
require_once __DIR__ . '/../config/db.php';

function getCompanyByFullCredentials(PDO $pdo, string $name, string $siret, string $email, string $password): ?array {
    $stmt = $pdo->prepare("SELECT * FROM companies WHERE company_name = :name AND siret = :siret AND email_company = :email AND password_company = :password");
    $stmt->execute([
        ':name'     => $name,
        ':siret'    => $siret,
        ':email'    => $email,
        ':password' => $password
    ]);
    return $stmt->fetch() ?: null;
}
