<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultats des vols</title>
</head>
<body>
    <h1>Résultats des vols - Aller</h1>

    <?php if (empty($allerFlights)): ?>
        <p>Aucun vol disponible pour cette date.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($allerFlights as $flight): ?>
                <li>
                    <strong><?= htmlspecialchars($flight['flight_company_name']) ?></strong><br>
                    De <?= htmlspecialchars($flight['depart_name']) ?> 
                    à <?= htmlspecialchars($flight['arrive_name']) ?><br>
                    Départ : <?= htmlspecialchars($flight['flight_depart_time']) ?> <br>
                    Arrivée : <?= htmlspecialchars($flight['flight_arrive_time']) ?> <br>
                    Prix : <?= htmlspecialchars($flight['flight_price']) ?> €<br>

                    <?php if ($_GET['type_flight'] === '1'): ?>
                        <!-- Aller-Retour: Next page goes to return flight selection -->
                        <form action="flight_results_return_controller.php" method="GET">
                            <input type="hidden" name="aller_flight_id" value="<?= $flight['flight_id'] ?>">
                            <button type="submit">Choisir ce vol</button>
                        </form>
                    <?php else: ?>
                        <!-- Aller simple: Show booking -->
                        <form action="flight_booking_controller.php" method="POST">
                            <input type="hidden" name="flight_id" value="<?= $flight['flight_id'] ?>">
                            <input type="hidden" name="guests" value="<?= htmlspecialchars($_GET['guests']) ?>">
                            <button type="submit">Réserver ce vol</button>
                        </form>
                    <?php endif; ?>
                </li>
                <hr>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>
</html>
