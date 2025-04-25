<?php
session_start();

if (!isset($_SESSION['company_id'])) {
    header("Location: connection_company.php?error=1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bienvenue</title>
</head>
<body>
    <p>AHHHHHHHHHHHHH CA MARCHEEEEEEE</p>
</body>
</html>
