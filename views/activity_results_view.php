<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>results d'Activités</title>
    <link rel="stylesheet" href="../public/css/home.css">
    <link rel="stylesheet" href="../public/css/header.css">
    <link rel="stylesheet" href="../public/css/footer.css">
</head>
<body>
    <?php require_once __DIR__ . '/header.php'; ?>

<h1>Results of activities</h1>

<?php foreach ($themes as $theme) { ?>
        <a href="?city_id=<?= urlencode($city_id) ?>&theme_id=<?= $theme['theme_id'] ?>">
            <h3><?= htmlspecialchars($theme['theme_name']) ?></h3>
        </a>
<?php } ?>

<ul>
<?php foreach ($activities as $activity) { ?>
    <li>
        <h3><?= htmlspecialchars($activity['activity_name']) ?></h3>
        <span><?= htmlspecialchars($activity['description']) ?></span>
        <a href="activity_detail_controller.php?id=<?= $activity['activity_id'] ?>">Détails</a>
    </li>
<?php } ?>
</ul>
    <?php require_once __DIR__ . '/footer.php'; ?>

</body>
</html>