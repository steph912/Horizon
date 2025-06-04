<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Résumé de réservation</title>
    <link rel="stylesheet" href="../public/css/home.css">
  <link rel="stylesheet" href="../public/css/header.css">
  <link rel="stylesheet" href="../public/css/footer.css">
  <link rel="stylesheet" href="../public/css/room_book.css">
</head>
<body>
<?php require_once __DIR__ . '/header.php'; ?>
<h1>Votre Réservation</h1>
<div class= "main-container">
<form name="roombook-info" action="../controllers/booking_controller.php" method="post">

    <p>Check-in: <?= $_SESSION['checkin_date'] ?? 'Non spécifié' ?></p>
    <p>Check-out: <?= $_SESSION['checkout_date'] ?? 'Non spécifié' ?></p>
    <p>Voyageurs: <?= $_SESSION['guests'] ?></p>
    <p>Nombre de nuit(s): <?= $_SESSION['total_night'] ?></p>

    <h3>Chambres sélectionnées :</h3>
    <ul>
    <?php
    $roomNames = $_SESSION['room_name'] ?? [];
    $roomQtys = $_SESSION['room_qty'] ?? [];
    $roomPrice = $_SESSION['room_price'] ?? [];
    $roomIds = $_SESSION['room_id'] ?? [];
    $totalNights = (int) ($_SESSION['total_night'] ?? 1);

    for ($i = 0; $i < count($roomNames); $i++) {
        $totalPrice = $roomQtys[$i] * $roomPrice[$i] * $totalNights;
    ?>
        <li>
            <?= htmlspecialchars($roomNames[$i]) ?> — Quantité: <?= $roomQtys[$i] ?> — Prix total: <?= $totalPrice ?>€
        </li>

        <input type="hidden" name="room_id[]" value="<?= $roomIds[$i] ?>">
        <input type="hidden" name="room_name[]" value="<?= htmlspecialchars($roomNames[$i]) ?>">
        <input type="hidden" name="room_qty[]" value="<?= $roomQtys[$i] ?>">
        <input type="hidden" name="room_price[]" value="<?= $roomPrice[$i] ?>">
    <?php } ?>
    </ul>

    <p><strong>Montant total à payer: <?= $_SESSION['total_amount'] ?> €</strong></p>

    <input type="hidden" name="checkin_date" value="<?= $_SESSION['checkin_db'] ?? '' ?>">
    <input type="hidden" name="checkout_date" value="<?= $_SESSION['checkout_db'] ?? '' ?>">
    <input type="hidden" name="total_night" value="<?= $_SESSION['total_night'] ?? 1 ?>">
    <input type="hidden" name="guests" value="<?= $_SESSION['guests'] ?? 0 ?>">

    <button name="submit_hotel" type="submit">Ajouter au panier</button>
</form>
    </div>
    <div class = "button">
<a href="../controllers/home_controller.php">Retour</a> </div>
<?php require_once __DIR__ . '/footer.php'; ?>
</body>
</html>
