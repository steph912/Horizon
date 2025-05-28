<?php
if (!isset($_SESSION['flight_booking'])) {
    die("Aucune réservation trouvée.");
}

$booking = $_SESSION['flight_booking'];
$flights = $booking['flights'];
$guests = $booking['guests'];
$totalPrice = $booking['total_price'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Confirmation de vol</title>
</head>
<body>
<h1>Confirmation de votre vol (<?= $booking['type'] === 'Aller-simple' ? 'Aller-simple' : 'Aller-Retour' ?>)</h1>
    <h2>Détails du vol</h2>
    <ul>
        <?php foreach ($flights as $flight): ?>
            <li>
                <strong>Vol ID:</strong> <?= $flight['flight_id'] ?><br>
                <strong>De:</strong> <?= $flight['depart_airport_name'] ?> à <?= $flight['arrive_airport_name'] ?><br>
                <strong>Départ:</strong> <?= $flight['flight_depart_time'] ?><br>
                <strong>Arrivée:</strong> <?= $flight['flight_arrive_time'] ?><br>
                <strong>Prix unitaire:</strong> <?= number_format($flight['flight_price'], 2) ?> €
            </li>
            <hr>
        <?php endforeach; ?>
    </ul>

    <p><strong>Nombre de passagers:</strong> <?= $guests ?></p>
    <p><strong>Prix total:</strong> <?= number_format($totalPrice, 2) ?> €</p>

    <form action="#" method="POST">
        <button type="submit">Confirmer la réservation</button>
    </form>
<a href="../controllers/home_controller.php">Retour</a>
</body>
</html>
