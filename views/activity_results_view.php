<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>results d'Activités</title>
    <link rel="stylesheet" href="/horizon/public/css/home.css">
    <link rel="stylesheet" href="/horizon/public/css/activity_results.css">
    <link rel="stylesheet" href="/horizon/public/css/header.css">
    <link rel="stylesheet" href="/horizon/public/css/footer.css">

</head>
<body>
    <?php require_once __DIR__ . '/header.php'; ?>
<div class= "hero">

<h1>Explorez les lieux incontournables de votre destination</h1>

<?php foreach ($themes as $theme) {
    $isActive = isset($_GET['theme_id']) && $_GET['theme_id'] == $theme['theme_id'];

    $link = "?city_id=" . urlencode($city_id);
    if (!$isActive) {
        $link .= "&theme_id=" . $theme['theme_id'];
    }
    ?>
    <a class="theme-button <?= $isActive ? 'active' : '' ?>" href="<?= $link ?>">
        <?= htmlspecialchars($theme['theme_name']) ?>
    </a>
<?php } ?>

<ul class="activity-grid">
    <?php foreach ($activities as $activity) { ?>
        <li class="activity-card">
            <div class="activity-img">
                <img src="<?= htmlspecialchars($activity['main_image'] ?? '/horizon/public/images/hotel.png') ?>" alt="<?= htmlspecialchars($activity['activity_name']) ?>">
            </div>
            <div class="activity-info">
                <h3><?= htmlspecialchars($activity['activity_name']) ?></h3>
                <p><?= htmlspecialchars($activity['description']) ?></p>
                <a href="/horizon/controllers/activity_detail_controller.php?id=<?= $activity['activity_id'] ?>" class="details-link">Détails</a>
            </div>
        </li>
    <?php } ?>
</ul>
    </div>
    <?php require_once __DIR__ . '/footer.php'; ?>

</body>
</html>