<?php
require_once __DIR__ . '/../models/booking_model.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Réservations</title>
</head>
<body>

<h1>Mes Réservations</h1>

<?php if (!empty($bookings)): ?>
    <?php foreach ($bookings as $booking): ?>
        <div class="booking">
            <p>Check-in: <?= $booking['checkin_date'] ?></p>
            <p>Check-out: <?= $booking['checkout_date'] ?></p>
            <p>Voyageurs: <?= $booking['total_guests'] ?></p>
            <p>Montant: <?= $booking['total_amount'] ?> €</p>
            <p>Chambres: <?= $booking['room_names'] ?></p>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>Aucune réservation.</p>
<?php endif; ?>

</body>
</html>
