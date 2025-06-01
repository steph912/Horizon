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
    <h1>Résultats de recherche d'hôtels</h1>
<div class="main-container">

    <?php if (count($results) > 0){ ?>
    <ul>
        <?php foreach ($results as $hotel): ?>
        <li><a href="hotel_detail_controller.php?id=<?= $hotel['hotel_id'] ?>">
                    <?= $hotel['hotel_name'] ?> - <?= $hotel['hotel_price'] ?>€ - <?= $hotel['hotel_rating'] ?>
            </a>
        </li>
        <?php endforeach; ?>
    </ul>

    <?php } else {  ?>
        <p>Aucun hôtel trouvé.</p>
    <?php }; ?>
    </div>
<?php require_once __DIR__ . '/footer.php'; ?>
</body>
</html>
