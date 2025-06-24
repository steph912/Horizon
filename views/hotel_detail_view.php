<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../public/css/home.css">
  <link rel="stylesheet" href="../public/css/header.css">
  <link rel="stylesheet" href="../public/css/footer.css">
  <link rel="stylesheet" href="../public/css/hotel_detail.css">
</head>
<body>
<?php require_once __DIR__ . '/header.php'; ?>
<?php include __DIR__ . '/infoUser_section.php' ?>

<section class="hero">
    <a href="hotel_results_controller.php" class="btn-retour">Retour</a>
    <section class="hotel-detail-container">
    <div class="left-column">
        <h1 class="hotel-name"><?= $hotel['hotel_name'] ?></h1>
        <div class="info-row">
            <div class="hotel-rating">
                <span class="score"><?= $hotel['hotel_rating'] ?></span>
                <?php
            $rating = $hotel['hotel_rating'];
            if ($rating < 2) {
                echo "<p class='rating-comment'>C'est tellement horrible! Je reviens plus jamais! C'est pas propre est tellement plus petit que dans les images!</p>";
            } elseif ($rating >= 2 && $rating < 4) {
                echo "<p class='rating-comment'>C'est correct, rien d'extra ordinaire mais ça fait l'affaire pour quelques nuit, il y ale nécessaire pour passez les vacances</p>";
            } else {
                echo "<p class='rating-comment'>Super bien l'hôtel, je reviendrais dans le future avec mes amies et ma famille. Plein de choses a faire même dans l'hôtel, super propre et le staff étaients tous très simpa, je conceil fortement!</p>";
            }
            ?>
        <div class="spacer"></div>
        <p class="hotel-meta"><strong>📍<?= $hotel['city_name']?> </strong></p>
        <p class="hotel-meta"><strong>Description :</strong> <?= $hotel['hotel_description'] ?></p>
        </div>

        <div class="hotel-tags">
            <span class="tag">Prix : <?= $hotel['hotel_price'] ?> €</span>
            <span class="tag <?= $hotel['hotel_availability'] ? 'available' : 'unavailable' ?>">
            <?= $hotel['hotel_availability'] ? 'Disponible' : 'Indisponible' ?>
            </span>
        </div>
        </div>

        <section class="image-gallery">
        <img src="../public/images/hotel.png" alt="Photo hôtel 1">
        <img src="../public/images/hotel2.png" alt="Photo hôtel 2">
        <img src="../public/images/hotel3.png" alt="Photo hôtel 3">
        <img src="../public/images/hotel4.png" alt="Photo hôtel 4">
        <img src="../public/images/hotel5.png" alt="Photo hôtel 5">
        <img src="../public/images/hotel6.png" alt="Photo hôtel 6">
        </section>

    </div>

    <div class="button-container">
    <a class="button-reserve" href="room_check_controller.php?id=<?= $hotel['hotel_id'] ?>">Choisir cet hôtel</a>
    </div>
    </section>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>
</body>
</html>