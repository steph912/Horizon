<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultats des vols retour</title>
</head>
<body>
    <h1>Résultats des vols - Retour</h1>

    <?php if (empty($retourFlights)) { ?>
        <p>Aucun vol disponible </p>
    <?php } else { ?>
        <ul>
            <?php foreach ($retourFlights as $flight) { ?>
                <li>  <strong><?= $flight['flight_company_name'] ?></strong></br>
                    De <strong> <?= htmlspecialchars($flight['depart_city']) ?> </strong>
                    à <strong> <?= htmlspecialchars($flight['arrive_city']) ?> </strong><br>

                    De <?= $flight['depart_iata'] ?>  à <?= $flight['arrive_iata'] ?> <br>

                    Départ : <?= $flight['flight_depart_time'] ?> <br>
                    Arrivée : <?= $flight['flight_arrive_time'] ?> <br>
                    Prix : <?= $flight['flight_price'] ?> €<br>

                    <form action="#" method="POST">
                        <input type="hidden" name="aller_flight_id" value="<?= $_GET['aller_flight_id'] ?>">
                        <input type="hidden" name="retour_flight_id" value="<?= $flight['flight_id'] ?>">
                        <input type="hidden" name="guests" value="<?= $guests ?>">
                        <button type="submit">Réserver ce voyage Aller-Retour</button>
                    </form>

                </li>
            <?php } ?>
        </ul>
    <?php } ?>

    
</body>
</html>
