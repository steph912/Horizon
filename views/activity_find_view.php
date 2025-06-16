<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Recherche d'hôtels</title>
</head>
<body>
    <h1>Activités</h1>

    <h1></h1>
    <form action="activity_results_controller.php" method="GET">
       <input list="city-list" name="place" placeholder="Search by destination">
        <datalist id="city-list">
            <?php foreach ($cities as $city) { ?>
                <option value="<?= $city['city_name'] ?>">
            <?php }  ?>
        </datalist>

        <button type="submit">Rechercher</button>
    </form>


    <script>
</body>
</html>
