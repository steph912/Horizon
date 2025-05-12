<?php
session_start();
if (!isset($_SESSION['company_name'])) {
    header("Location: ./company_connection_view.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Page Entreprise - Réservations</title>
</head>
<body>
    <h1>Bienvenue <?= htmlspecialchars($_SESSION['company_name']) ?> !</h1>
    <h2>Page de gestion des offres</h2>
    <div class="button-container">
        <a href="./company_add_offer_view.php"><button class="btn">Ajouter une offre</button></a>
        <a href="./company_offer_status_view.php"><button class="btn">Statut des offres</button></a>
        <a href="./company_reservations_view.php"><button class="btn">Suivi des réservations</button></a>
    </div>
</body>
</html>
