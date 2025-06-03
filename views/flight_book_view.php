<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résumé de réservation</title>

</head>
<body>

    <h1>Résumé de votre vol (<?= $type ?>)</h1>

    <h2>Détails du ou des vol(s)</h2>
    <ul>
        <?php foreach ($flights as $flight): ?>
            <li class="flight">
                <strong>Compagnie :</strong> <?= htmlspecialchars($flight['flight_company_name']) ?><br>
                <strong>Numéro du vol:</strong> <?= $flight['flight_number'] ?><br>
                <strong>De :</strong> <?= htmlspecialchars($flight['depart_airport_name']) ?> (<?= $flight['depart_iata'] ?>)<br>
                <strong>À :</strong> <?= htmlspecialchars($flight['arrive_airport_name']) ?> (<?= $flight['arrive_iata'] ?>)<br>
                <strong>Départ :</strong> <?= $flight['flight_depart_time'] ?><br>
                <strong>Arrivée :</strong> <?= $flight['flight_arrive_time'] ?><br>
                <strong>Durée :</strong> <?= $flight['flight_duration'] ?><br>
                <strong>Prix unitaire :</strong> <?= $flight['flight_price'] ?> €
            </li>
            <hr>
        <?php endforeach; ?>
    </ul>

    <p><strong>Nombre de passagers :</strong> <?= $guests ?></p>
    <p><strong>Prix total :</strong> <?= number_format($totalPrice, 2) ?> €</p>

    <form action="booking_controller.php" method="POST">
        <input type="hidden" name="confirm" value="1">
        <button type="submit">Confirmer la réservation</button>
    </form>

</body>
</html>
