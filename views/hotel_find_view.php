<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Recherche d'hôtels</title>
    <link rel="stylesheet" href="../public/css/home.css">
  <link rel="stylesheet" href="../public/css/header.css">
  <link rel="stylesheet" href="../public/css/footer.css">
</head>
<body>
    <?php require_once __DIR__ . '/header.php'; ?>
    <h1>Recherche d'hôtels</h1>

    <!-- pathway may need to be modified accordingly -->
    <form action="hotel_results_controller.php" method="GET" onSubmit="return validateForm(this);">
        <input list="hotel-list" name="keyword" placeholder="Mot-clé">
        <!-- showing a list of hotels for suggestions while user typing preferences -->
         <!-- handled with functions getAllHotels in hotel_model-->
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

        <label for="checkin">Check In</label>
        <input name="checkin" id="checkin" type="date" required />

        <label for="checkout">Check Out</label>
        <input name="checkout" id="checkout" type="date" required />

        <label for="guests">Voyageurs</label>
        <select name="guests" id="guests" required>
            <option value="0">0</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
            <option value="6">6</option>
            <option value="7">7</option>
            <option value="8">8</option>
            <option value="9">9</option>
            <option value="10">10</option>
        </select>

        <select name="sort">
            <option value="">-- Trier par --</option>
            <option value="prix_asc">Prix croissant</option>
            <option value="prix_desc">Prix décroissant</option>
            <option value="étoiles">Étoiles</option>
        </select>

        <button type="submit">Rechercher</button>
    </form>

    <!-- front-end to verify if number of guest and checkin checkout date are filled/checked -->
    <script>

        document.addEventListener("DOMContentLoaded", function() {
            const startDate = document.getElementById("checkin");
            const endDate = document.getElementById("checkout");

            const todayStr = new Date().toISOString().split("T")[0];

            startDate.min = todayStr;
            endDate.min = todayStr;
        });


        function validateForm(form) {
            var checkin = form.checkin.value;
            var checkout = form.checkout.value;
            var guests = form.guests.value;

            if (!checkin || !checkout) {
                alert("choisissez une date.");
                return false;
            }

            if (guests == 0) {
                alert("choisissez le nombre de voyageurs.");
                return false;
            }

            return true;
        }

        
    </script>
    <?php require_once __DIR__ . '/footer.php'; ?>
</body>
</html>
