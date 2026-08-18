<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Résumé de réservation</title>
    <link rel="stylesheet" href="/horizon/public/css/home.css">
    <link rel="stylesheet" href="/horizon/public/css/header.css">
    <link rel="stylesheet" href="/horizon/public/css/footer.css">
    <link rel="stylesheet" href="/horizon/public/css/room_book.css?v=<?= time() ?>">
</head>
<body>
<?php require_once __DIR__ . '/header.php'; ?>
<div class="hero">
    <h1 class="hero-title">Votre Réservation</h1>

    <div class="main-container reservation-summary">
        <form name="roombook-info" action="/horizon/controllers/booking_controller.php" method="post">

            <section class="booking-details">
                <h2>Détails de votre séjour</h2>
                <p><strong>Check-in:</strong> <?= $_SESSION['checkin_date'] ?? 'Non spécifié' ?></p>
                <p><strong>Check-out:</strong> <?= $_SESSION['checkout_date'] ?? 'Non spécifié' ?></p>
                <p><strong>Voyageurs:</strong> <?= $_SESSION['guests'] ?></p>
                <p><strong>Nombre de nuit(s):</strong> <?= $_SESSION['total_night'] ?></p>
            </section>

            <section class="room-selection">
                <h2>Chambres sélectionnées</h2>
                <ul class="room-list">
                    <?php
                    $roomNames = $_SESSION['room_name'] ?? [];
                    $roomQtys = $_SESSION['room_qty'] ?? [];
                    $roomPrice = $_SESSION['room_price'] ?? [];
                    $roomIds = $_SESSION['room_id'] ?? [];
                    $totalNights = (int) ($_SESSION['total_night'] ?? 1);

                    for ($i = 0; $i < count($roomNames); $i++) {
                        $totalPrice = $roomQtys[$i] * $roomPrice[$i] * $totalNights;
                    ?>
                        <li class="room-item">
                            <span class="room-name"><?= htmlspecialchars($roomNames[$i]) ?></span> — 
                            <span class="room-qty">Quantité: <?= $roomQtys[$i] ?></span> — 
                            <span class="room-total">Prix total: <?= $totalPrice ?> €</span>
                        </li>

                        <input type="hidden" name="room_id[]" value="<?= $roomIds[$i] ?>">
                        <input type="hidden" name="room_name[]" value="<?= htmlspecialchars($roomNames[$i]) ?>">
                        <input type="hidden" name="room_qty[]" value="<?= $roomQtys[$i] ?>">
                        <input type="hidden" name="room_price[]" value="<?= $roomPrice[$i] ?>">
                    <?php } ?>
                </ul>
            </section>

            <section class="total-amount">
                <p><strong>Montant total à payer:</strong> <?= $_SESSION['total_amount'] ?> €</p>
            </section>

            <input type="hidden" name="checkin_date" value="<?= $_SESSION['checkin_db'] ?? '' ?>">
            <input type="hidden" name="checkout_date" value="<?= $_SESSION['checkout_db'] ?? '' ?>">
            <input type="hidden" name="total_night" value="<?= $_SESSION['total_night'] ?? 1 ?>">
            <input type="hidden" name="guests" value="<?= $_SESSION['guests'] ?? 0 ?>">

            <div class="form-actions">
                <button name="submit_hotel" type="submit" class="btn">Ajouter au panier</button>
            </div>
        </form>

        <div class="back-button">
            <a href="/horizon/controllers/home_controller.php" class="btn btn-secondary">Retour</a>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>
</body>
</html>
