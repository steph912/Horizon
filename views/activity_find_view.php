<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Recherche d'Activités</title>
    <link rel="stylesheet" href="../public/css/home.css">
    <link rel="stylesheet" href="../public/css/activity_find.css">
    <link rel="stylesheet" href="../public/css/header.css">
    <link rel="stylesheet" href="../public/css/footer.css">
  
</head>
<body>
    <?php require_once __DIR__ . '/header.php'; ?>

   <h1>Activités</h1>

<form id="activityForm" action="activity_results_controller.php" method="GET">
    <input list="city-list" name="city" id="cityInput" placeholder="Search by destination" required>
    
    <datalist id="city-list">
        <?php foreach ($cities as $city) { ?>
            <option value="<?= htmlspecialchars($city['city_name']) ?>" data-id="<?= $city['city_id'] ?>"></option>
        <?php } ?>
    </datalist>

    <input type="hidden" name="city_id" id="cityIdInput">
    
    <button type="submit">Rechercher</button>
</form>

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
    <?php require_once __DIR__ . '/footer.php'; ?>

</body>
</html>
