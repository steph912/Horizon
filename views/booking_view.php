<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Réservations</title>
    <link rel="stylesheet" href="/horizon/public/css/home.css">
    <link rel="stylesheet" href="/horizon/public/css/header.css">
    <link rel="stylesheet" href="/horizon/public/css/footer.css">
    <link rel="stylesheet" href="/horizon/public/css/booking.css?v=<?= time() ?>">
</head>
<body>
  <?php require_once __DIR__ . '/header.php'; ?>
  <div class ="main-container">
<h1>Mes Réservations</h1>

<?php if (!empty($bookings)): ?>
    <h2>Réservations d'hôtel</h2>
    <?php foreach ($bookings as $booking): ?>
        <div class="booking">
            <p><strong>Check-in :</strong> <?= htmlspecialchars($booking['checkin_date']) ?></p>
            <p><strong>Check-out :</strong> <?= htmlspecialchars($booking['checkout_date']) ?></p>
            <p><strong>Voyageurs :</strong> <?= htmlspecialchars($booking['guests']) ?></p>
            <p><strong>Montant :</strong> <?= htmlspecialchars($booking['total_amount']) ?> €</p>
            <p><strong>Chambres :</strong> <?= htmlspecialchars($booking['room_names']) ?></p>
            <form method="post" onsubmit="return confirm('Supprimer cette réservation ?');">
                <input type="hidden" name="delete_booking_id" value="<?= $booking['booking_id'] ?>">
                <button type="submit" class="delete-button">Supprimer</button>
            </form>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>Aucune réservation pour le moment.</p>
<?php endif; ?>

<?php if (!empty($flightBookings)): ?>
    <h2>Réservations de vol</h2>
    <?php foreach ($flightBookings as $flight): ?>
        <div class="booking">
            <p><strong>Numéro de vol :</strong> <?= htmlspecialchars($flight['flight_number']) ?></p>
            <p><strong>Départ :</strong> <?= htmlspecialchars($flight['depart_city']) ?> (<?= htmlspecialchars($flight['depart_airport']) ?>)</p>
            <p><strong>Arrivée :</strong> <?= htmlspecialchars($flight['arrive_city']) ?> (<?= htmlspecialchars($flight['arrive_airport']) ?>)</p>
            <p><strong>Date de départ :</strong> <?= htmlspecialchars($flight['flight_depart_time']) ?></p>
            <p><strong>Date d'arrivée :</strong> <?= htmlspecialchars($flight['flight_arrive_time']) ?></p>
            <p><strong>Voyageurs :</strong> <?= htmlspecialchars($flight['guests']) ?></p>
            <p><strong>Prix :</strong> <?= htmlspecialchars($flight['price']) ?> €</p>

            <form method="post" onsubmit="return confirm('Supprimer cette réservation de vol ?');">
                <input type="hidden" name="delete_flight_booking_id" value="<?= $flight['id'] ?>">
                <button type="submit" class="delete-button">Supprimer</button>
            </form>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>Aucune réservation de vol pour le moment.</p>
<?php endif; ?>


<?php if (!empty($activityBookings)): ?>
    <h2>Réservations d'activités</h2>
    <?php foreach ($activityBookings as $booking): 
        $start = date('d/m/Y H:i', strtotime($booking['start_time']));
    ?>
        <div class="booking">
            <p><strong>Activité :</strong> <?= htmlspecialchars($booking['activity_name']) ?></p>
            <p><strong>Date & heure :</strong> <?= $start ?></p>
            <p><strong>Voyageurs :</strong> <?= htmlspecialchars($booking['guests']) ?></p>
            <p><strong>Prix :</strong> <?= htmlspecialchars($booking['price']) ?> €</p>

            <form method="post" onsubmit="return confirm('Supprimer cette réservation d’activité ?');">
                <input type="hidden" name="delete_activity_booking_id" value="<?= $booking['id'] ?>">
                <button type="submit" class="delete-button">Supprimer</button>
            </form>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>Aucune réservation d’activité pour le moment.</p>
<?php endif; ?>

</div>

<div class="total">
    <p><strong>Total : </strong><?= htmlspecialchars($order_summary['total_amount']) ?> €</p>
    <!-- <a class="btn-payer" href="/horizon/controllers/bookingconfirm_controller.php?user_id=<?= $userId ?>">Payer</a> -->
    <!-- <a class="btn-payer" href="/horizon/controllers/payement.php?<?= $userId ?>">Payer</a> -->
    <form action="/horizon/controllers/payement.php" method="POST" class="form">

    <input type="hidden" name="order_amount" value=<?= htmlspecialchars($order_summary['total_amount']) ?>>
    <input type="hidden" name="order_id" value="<?= $userId ?>">

    <button type="submit" class="btn-payer">Valider le paiement</button>
  </form>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
</body>
</html>