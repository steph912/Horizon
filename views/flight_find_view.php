<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Recherche d'hôtels</title>
</head>
<body>
    <h1>Recherche de vols</h1>

    <form action="#" method="GET" onSubmit="return validateForm(this);">
        <!-- <label for="type_flight">Type de vols</label> -->
        <select name="type_flight" id="type_flight" required>
            <option value="1">Aller-Retour</option>
            <option value="2">Aller simple</option>
            <!-- <option value="3">Multidestination</option> -->
        </select>

        <input list="city-list" name="city-depart" placeholder="Ville de départ">
        <datalist id="city-list">
            <?php foreach ($cities as $city): ?>
                <option value="<?= $city['city_name'] ?> - <?= $city['country_name'] ?>">
            <?php endforeach; ?>
        </datalist>

        <input list="city-list" name="city-arrive" placeholder="Ville d'arrivée">
        <datalist id="city-list">
            <?php foreach ($cities as $city): ?>
                <option value="<?= $city['city_name'] ?> - <?= $city['country_name'] ?>">
            <?php endforeach; ?>
        </datalist>


        <label for="depart-date">Départ</label>
        <input name="depart-date" id="depart-date" type="date" required />

        <label for="arrive-date" id="arrive-label" >Arrivée</label>
        <input name="arrive-date" id="arrive-date" type="date" required />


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

//bloque l'utilisateur de choisir le passé - on vous emmène où vous le voulez mais pas jusqu'à là quoi
document.addEventListener("DOMContentLoaded", function() {
    const startDate = document.getElementById("depart-date");
    const endDate = document.getElementById("arrive-date");

    const todayStr = new Date().toISOString().split("T")[0];

    startDate.min = todayStr;
    endDate.min = todayStr;
});

//faire disparaitre date d'arrivée si l'utilisateur choisi aller-simple
function toggleArriveDate() {
    const flightType = document.getElementById("type_flight").value;
    const arriveLabel = document.getElementById("arrive-label");
    const arriveInput = document.getElementById("arrive-date");

    if (flightType === "2") { //aller simple -> non retour
        arriveLabel.style.display = "none";
        arriveInput.style.display = "none";
        arriveInput.removeAttribute("required");
    } else {
            arriveLabel.style.display = "inline";
            arriveInput.style.display = "inline";
        }
    }
    toggleArriveDate();
    document.getElementById("type_flight").addEventListener("change", toggleArriveDate);

    function validateForm(form) {
        const departDate = form["depart-date"].value;
        const arriveDate = form["arrive-date"].value;
        const cityDepart = form["city-depart"].value.trim();
        const cityArrive = form["city-arrive"].value.trim();
        const guests = form["guests"].value;

        if (!departDate) {
            alert("Veuillez entrer une date de départ");
            return false;
        }
            
        if (form["type_flight"].value === "1") { // Aller-Retour
            if (!arriveDate) {
                alert("Veuillez entrer une date de retour");
                return false;
            }
        }

        if (!cityDepart) {
            alert("Veuillez indiquer la ville de départ");
            return false;
        }

        if (!cityArrive) {
            alert("Veuillez indiquer la ville d'arrivée");
            return false;
        }

        if (guests === "0") {
            alert("Veuillez sélectionner au moins un voyageur");
            return false;
        }

        return true;
    }
    </script>
</body>
</html>
