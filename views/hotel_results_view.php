<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Results</title>
    <link rel="stylesheet" href="/horizon/public/css/home.css">
  <link rel="stylesheet" href="/horizon/public/css/header.css">
  <link rel="stylesheet" href="/horizon/public/css/footer.css">
  <link rel="stylesheet" href="/horizon/public/css/hotel_result.css">
</head>
<body>
<?php require_once __DIR__ . '/header.php'; ?>
<?php include __DIR__ . '/infoUser_section.php' ?>

<section class= "hero">
    <h1><strong>Résultats de recherche d'hôtels (<?php echo (count($results)) ?>)</strong></h1>
    <a href="/horizon/controllers/hotel_find_controller.php" class="btn-retour">Retour</a>
<div class="main-container">

    <?php if (count($results) > 0){ ?>
        <?php foreach ($results as $hotel): ?>
            <div class="hotel-offer-card">
                <div class="hotel-offer-img">
                    <img src="<?= htmlspecialchars($hotel['hotel_image'] ?? '/horizon/public/images/hotel.png') ?>" alt="<?= htmlspecialchars($hotel['hotel_name']) ?>">
                </div>
                <div class="hotel-offer-content">
                    <div class="hotel-offer-header">
                        <h2>
                            <strong><?= htmlspecialchars($hotel['hotel_name']) ?></strong>
                        </h2>
                        <span class="hotel-offer-price"><?= $hotel['hotel_price'] ?>€</span>
                    </div>
                    <div class="hotel-offer-rating">
                        <span class="rating"><?= $hotel['hotel_rating'] ?></span>
                    </div>
                    <div class="hotel-offer-description">
                        <?= htmlspecialchars($hotel['hotel_description']) ?>
                    </div>
                    <div class="hotel-offer-actions">
                        <a href="/horizon/controllers/hotel_detail_controller.php?id=<?= $hotel['hotel_id'] ?>" class="btn-view-hotel">Voir l'hôtel</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php } else {  ?>
        <p>Aucun hôtel trouvé.</p>
    <?php }; ?>
</div>

</section>
<?php require_once __DIR__ . '/footer.php'; ?>
</body>
</html>
