<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Results</title>
</head>
<body>

<?php include __DIR__ . '/infoUser_section.php' ?>

    <h2>Résultats de recherche d'hôtels</h2>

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

</body>
</html>
