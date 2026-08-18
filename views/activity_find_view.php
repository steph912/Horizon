<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Recherche d'Activités</title>
    <link rel="stylesheet" href="/horizon/public/css/home.css">
    <link rel="stylesheet" href="/horizon/public/css/activity_find.css">
    <link rel="stylesheet" href="/horizon/public/css/header.css">
    <link rel="stylesheet" href="/horizon/public/css/footer.css">
  
</head>
<body>
    <?php require_once __DIR__ . '/header.php'; ?>
<div class="hero">

    <h1><strong>En manque d’idées ? </strong> On en a plein pour vous</h1>
    <p>où que vous alliez.</p>

<form id="activityForm" class="search-bar" action="/horizon/controllers/activity_results_controller.php" method="GET">
    <input list="city-list" name="city" id="cityInput" placeholder="Donne-moi le nom d'une ville" required>
    
    <datalist id="city-list">
        <?php foreach ($cities as $city) { ?>
            <option value="<?= htmlspecialchars($city['city_name']) ?>" data-id="<?= $city['city_id'] ?>"></option>
        <?php } ?>
    </datalist>

    <input type="hidden" name="city_id" id="cityIdInput">
    
    <button type="submit">Rechercher 🔍</button>
</form>

<h2>À découvrir</h2>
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

<script>
document.getElementById('activityForm').addEventListener('submit', function (e) {
    const input = document.getElementById('cityInput').value;
    const datalist = document.getElementById('city-list');
    const options = datalist.options;
    let cityId = null;

    for (let i = 0; i < options.length; i++) {
        if (options[i].value === input) {
            cityId = options[i].dataset.id;
            break;
        }
    }

    if (cityId) {
        document.getElementById('cityIdInput').value = cityId;
    } else {
        alert("Veuillez sélectionner une ville valide.");
        e.preventDefault(); // cancel submit if city not matched
    }
});
</script>
    <a href="/horizon/controllers/home_controller.php">Retour</a>
</div>
    
    <?php require_once __DIR__ . '/footer.php'; ?>

</body>
</html>
