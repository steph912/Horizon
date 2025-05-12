<?php
session_start();
require_once __DIR__ . '/../models/company_connection_model.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Accueil Page</title>
</head>
<body>
    <a class="button" href="../views/company_add_offer_view.php">Poster une offre</a>
    <a class="button" href="../views/company_offer_status_view.php">Statut des offres</a>
    <a class="button" href="../views/company_reservations_view.php">Suivi des réservations utilisateurs</a>
</body>
</html>
