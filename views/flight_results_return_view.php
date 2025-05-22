<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultats des vols retour</title>
</head>
<body>
    <h1>Résultats des vols - Retour</h1>

    <?php if (empty($retourFlights)): ?>
        <p>Aucun vol retour disponible pour cette date.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($retourFlights as $flight): ?>
                <li>
                    <strong><?= htmlspecialchars($flight['flight_company_name']) ?></strong><br>
                    De <?= htmlspecialchars($flight['depart_name']) ?>
                    à <?= htmlspecialchars($flight['arrive_name']) ?><br>
                    Départ : <?= htmlspecialchars($flight['flight_depart_time']) ?><br>
                    Arrivée : <?= htmlspecialchars($flight['flight_arrive_time']) ?><br>
                    Prix : <?= htmlspecialchars($flight['flight_price']) ?> €<br>

                    <form action="flight_booking_controller.php" method="POST">
                        <input type="hidden" name="aller_flight_id" value="<?= $_GET['aller_flight_id'] ?>">
                        <input type="hidden" name="retour_flight_id" value="<?= $flight['flight_id'] ?>">
                        <input type="hidden" name="guests" value="<?= htmlspecialchars($guests) ?>">
                        <button type="submit">Réserver ce voyage Aller-Retour</button>
                    </form>
                </li>
                <hr>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>
</html>
