<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Recherche d'hôtels</title>
    <link rel="stylesheet" href="/horizon/public/css/home.css">
  <link rel="stylesheet" href="/horizon/public/css/header.css">
  <link rel="stylesheet" href="/horizon/public/css/footer.css">
  <link rel="stylesheet" href="/horizon/public/css/hotel_find.css">
</head>
<body>
    <?php require_once __DIR__ . '/header.php'; ?>

<div class="hero">
    <h1><strong>Besoin de confort?</strong> Où et quand vous le voulez?</h1>
    <p>On vous emmène avec nous.</p>

    <form class="hotel-search-form" action="/horizon/controllers/hotel_results_controller.php" method="GET" onSubmit="return validateForm(this);">

        <div class="inputs-row">
            <input list="city-list" name="place" placeholder="Ville">
            <datalist id="city-list">
                <?php foreach ($cities as $city) { ?>
                    <option value="<?= $city['city_name'] ?>">
                <?php } ?>
            </datalist>

            <input list="type-list" name="type" placeholder="Type de l'hébergement">
            <datalist id="type-list">
                <?php foreach ($types as $type) { ?>
                    <option value="<?= $type['hotel_type'] ?>">
                <?php } ?>
            </datalist>
        </div>

        <div class="inputs-row">
            <div class="input-block">
                <label for="checkin">Date d’arrivée</label>
                <input name="checkin" id="checkin" type="date" required />
            </div>
            <div class="input-block">
                <label for="checkout">Date de départ</label>
                <input name="checkout" id="checkout" type="date" required />
            </div>
        </div>

        <div class="inputs-row">
            <label for="guests"></label>
            <select name="guests" id="guests" required>
                <option value="" disabled selected hidden>Voyageurs ?</option>
                <?php for ($i = 1; $i <= 10; $i++) { ?>
                    <option value="<?= $i ?>"><?= $i ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="inputs-row">
            <select name="sort">
                <option value="">-- Trier par --</option>
                <option value="prix_asc">Prix croissant</option>
                <option value="prix_desc">Prix décroissant</option>
                <option value="étoiles">Étoiles</option>
            </select>
        </div>

        <button type="submit">Rechercher</button>
    </form>

    <a href="/horizon/controllers/home_controller.php">Retour</a>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>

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
                alert("Choisissez une date");
                return false;
            }

            if (checkin > checkout) {
                alert("Veuillez entrer les dates valides");
                return false;
            }

            if (guests == 0) {
                alert("Choisissez le nombre de voyageurs.");
                return false;
            }

            return true;
        }

        
    </script>
    <?php require_once __DIR__ . '/footer.php'; ?>
</body>
</html>
