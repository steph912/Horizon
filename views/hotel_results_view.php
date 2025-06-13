<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Results</title>
    <link rel="stylesheet" href="../public/css/home.css">
  <link rel="stylesheet" href="../public/css/header.css">
  <link rel="stylesheet" href="../public/css/footer.css">
  <link rel="stylesheet" href="../public/css/hotel_result.css">
</head>
<body>
<?php require_once __DIR__ . '/header.php'; ?>
<?php include __DIR__ . '/infoUser_section.php' ?>
    <h1>Résultats de recherche d'hôtels (<?php echo (count($results)) ?>)</h1>
<div class="main-container">

    <?php if (count($results) > 0){ ?>
        <?php foreach ($results as $hotel): ?>
            <div class="hotel-offer-card">
                <div class="hotel-offer-img">
                    <img src="<?= !empty($hotel['hotel_image']) ? $hotel['hotel_image'] : '../public/images/hotel.png' ?>">
                </div>
                <div class="hotel-offer-content">
                    <div class="hotel-offer-header">
                        <h2>
                            <?= htmlspecialchars($hotel['hotel_name']) ?>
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
                        <a href="hotel_detail_controller.php?id=<?= $hotel['hotel_id'] ?>" class="btn-view-hotel">Voir l'hôtel</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php } else {  ?>
        <p>Aucun hôtel trouvé.</p>
    <?php }; ?>
</div>
<?php require_once __DIR__ . '/footer.php'; ?>
</body>
</html>
