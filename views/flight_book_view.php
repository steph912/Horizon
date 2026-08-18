<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résumé de réservation</title>
    <link rel="stylesheet" href="/horizon/public/css/flight_book.css">
    <link rel="stylesheet" href="/horizon/public/css/header.css">
    <link rel="stylesheet" href="/horizon/public/css/footer.css">
</head>
<body>
    <?php require_once __DIR__ . '/header.php'; ?>

    <div class="skybg">
    <h1>Résumé de votre vol (<?= $type ?>)</h1>

<form name="flightbook-info" action="/horizon/controllers/booking_controller.php" method="POST">
    <ul>
        <?php foreach ($flights as $flight) { ?>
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

    <input type="hidden" name="flight_id[]" value="<?= $flight['flight_id'] ?>">
    <input type="hidden" name="flight_number[]" value="<?= $flight['flight_number'] ?>">
    <input type="hidden" name="flight_company_name[]" value="<?= $flight['flight_company_name'] ?>">
    <input type="hidden" name="depart_airport_name[]" value="<?= $flight['depart_airport_name'] ?>">
    <input type="hidden" name="arrive_airport_name[]" value="<?= $flight['arrive_airport_name'] ?>">
    <input type="hidden" name="flight_depart_time[]" value="<?= $flight['flight_depart_time'] ?>">
    <input type="hidden" name="flight_arrive_time[]" value="<?= $flight['flight_arrive_time'] ?>">
    <input type="hidden" name="flight_price[]" value="<?= $flight['flight_price'] ?>">


    <?php } ?>

    </ul>

    <p><strong>Nombre de passagers :</strong> <?= $guests ?></p>
    <p><strong>Prix total :</strong> <?= number_format($totalPrice, 2) ?> €</p>

    <input type="hidden" name="guests" value="<?= $guests ?>">
    <input type="hidden" name="flight_totalprice" value="<?= number_format($totalPrice, 2) ?>">
    <button name="submit_flight" type="submit">Confirmer la réservation</button>
</form>
        </div>

<?php require_once __DIR__ . '/footer.php'; ?>
</body>
</html>
