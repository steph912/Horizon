<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Recherche d'hôtels</title>
    <link rel="stylesheet" href="../public/css/home.css">
  <link rel="stylesheet" href="../public/css/header.css">
  <link rel="stylesheet" href="../public/css/footer.css">
  <link rel="stylesheet" href="../public/css/hotel_find.css">
</head>
<body>
    <?php require_once __DIR__ . '/header.php'; ?>

    <h1>Recherche d'hôtels</h1>

<div class="main-container">
    <div class="where-container">
        <p>Où voulez-vous loger ?</p>
    <!-- pathway may need to be modified accordingly -->
    <form class = "form-container" action="hotel_results_controller.php" method="GET" onSubmit="return validateForm(this);">
        <input list="hotel-list" name="keyword" placeholder="Mot-clé">
        <!-- showing a list of hotels for suggestions while user typing preferences -->
         <!-- handled with functions getAllHotels in hotel_model-->
        <datalist id="hotel-list">
            <?php foreach ($hotels as $hotel) { ?>
                <option value="<?= $hotel['hotel_name'] ?>">
            <?php } ?>
        </datalist>

        <input list="city-list" name="place" placeholder="Ville">
        <!-- suggesting cities while user typing in 'place', handled by getAllCities -->
        <datalist id="city-list">
            <?php foreach ($cities as $city) { ?>
                <option value="<?= $city['city_name'] ?>">
            <?php }  ?>
        </datalist>
            </div>

            <div class="when-container">
        <p>Quand et pendant combien de temps ?</p>

        <label for="checkin">Du :</label>
        <input name="checkin" id="checkin" type="date" required/>

        <label for="checkout">Au :</label>
        <input name="checkout" id="checkout" type="date" required/>
    </div>

        <div class = "who-container">
        <p>Combien de personnes ?</p>
        
        <label for="guests">Nombre de voyageurs :</label>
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
            
    </div>
</div>
</div>

        <div class = "button">
            <select name="sort">
            <option value="">-- Trier par --</option>
            <option value="prix_asc">Prix croissant</option>
            <option value="prix_desc">Prix décroissant</option>
            <option value="étoiles">Étoiles</option>
        </select>
        <button type="submit">Rechercher</button>
        </div>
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
