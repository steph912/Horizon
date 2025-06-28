<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Recherche d'Activités</title>
    <link rel="stylesheet" href="../public/css/home.css">
    <link rel="stylesheet" href="../public/css/header.css">
    <link rel="stylesheet" href="../public/css/footer.css">
</head>
<body>
    <?php require_once __DIR__ . '/header.php'; ?>

    <h1>Activités</h1>

    <h1></h1>
    <form action="activity_results_controller.php" method="GET">
       <input list="city-list" name="city" placeholder="Search by destination">
        <datalist id="city-list">
            <?php foreach ($cities as $city) { ?>
                <option value="<?= $city['city_name'] ?>">
            <?php }  ?>
        </datalist>

        <button type="submit">Rechercher</button>
    </form>

    <?php require_once __DIR__ . '/footer.php'; ?>

</body>
</html>
