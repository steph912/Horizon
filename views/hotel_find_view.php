<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Recherche d'hôtels</title>
</head>
<body>
    <h1>Recherche d'hôtels</h1>

    <!-- pathway may need to be modified accordingly -->
    <form action="controllers/hotel_results_controller.php" method="GET" >
        <input list="hotel-list" name="keyword" placeholder="Mot-clé">
        <!-- showing a list of hotels for suggestions while user typing preferences -->
        <datalist id="hotel-list">
            <?php foreach ($hotels as $hotel): ?>
                <option value="<?= $hotel['hotel_name'] ?>">
            <?php endforeach; ?>
        </datalist>

        <input list="city-list" name="place" placeholder="Ville">
        <!-- suggesting cities while user typing in 'place', handled by getAllCities -->
        <datalist id="city-list">
            <?php foreach ($cities as $city): ?>
                <option value="<?= $city['city_name'] ?>">
            <?php endforeach; ?>
        </datalist>

        <select name="sort">
            <option value="">-- Trier par --</option>
            <option value="prix_asc">Prix croissant</option>
            <option value="prix_desc">Prix décroissant</option>
            <option value="étoiles">Étoiles</option>
        </select>

        <button type="submit">Rechercher</button>
    </form>
</body>
</html>
