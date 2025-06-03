<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Recherche d'hôtels</title>
    <link rel="stylesheet" href="../public/css/header.css">
    <link rel="stylesheet" href="../public/css/footer.css">
<style>
  body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
  }

  h1 {
    text-align: center;
    font-size: 28px;
  }

  .container {
    display: flex;
    flex-wrap : wrap;
    justify-content: center;
    gap: 20px;
    margin: 40px auto;
  }

  .form-group {
    width: 400px;
    padding: 16px;
    margin: 15px;
    border: 1px solid #ccc;
    border-radius: 12px;
    box-sizing: border-box;
    background-color:rgb(139, 185, 237);
  }

  label {
    display: block;
    margin-bottom: 6px;
    font-size: 16px;
    font-weight: bold;
  }

  input,
  select {
    width: 95%;
    padding: 10px;
    font-size: 15px;
    border-radius: 6px;
    border: 1px solid #aaa;
  }

  button[type="submit"] {
    width: 200px;
    margin-top: 20px ;
    margin-bottom: 20px ;

    padding: 12px 20px;
    font-size: 16px;
    border: 1px solid #444;
    background-color: white;
    border-radius: 8px;
    cursor: pointer;
    display: block;
    transition: background 0.2s;
  }

  button[type="submit"]:hover {
    background: #f3f3f3;
  }
</style>


</head>
<body>
    <?php require_once __DIR__ . '/header.php'; ?>
    <h1>Recherche de vols</h1>

    <form action="flight_results_controller.php" method="GET" onSubmit="return validateForm(this);">
    <div class="container">

    <div class="form-group">
    <select name="type_flight" id="type_flight" required>
            <option value="1">Aller-Retour</option>
            <option value="2">Aller simple</option>
            <!-- <option value="3">Multidestination</option> -->
        </select>
    </div>

    <datalist id="airport-list">
  <?php foreach ($airports as $airport) { ?>
    <option value="<?= $airport['city_name'] ?>, <?= $airport['airport_name'] ?> - <?= $airport['iata_code'] ?> | <?= $airport['country_name'] ?>">
  <?php } ?>
</datalist>

    <div class="form-group">  
    <input list="airport-list" name="airport_depart" placeholder="Départ">
    </div>
    <div class="form-group">  
    <input list="airport-list" name="airport_arrive" placeholder="Arrivée">
    </div>



    <div class="form-group">
        <label for="date_aller">Aller</label>
        <input name="date_aller" id="date_aller" type="date" required />
    </div>

     <div class="form-group" id="retour-label">
        <label for="date_retour" >Retour</label>
        <input name="date_retour" id="date_retour" type="date" required />
    </div>

    <div class="form-group">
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
    </div>
  
    <div class="form-group">
        <select name="sort" >
            <option value="">-- Trier par --</option>
            <option value="prix_asc">Prix croissant</option>
            <option value="prix_desc">Prix décroissant</option>
        </select>
    </div>

    <button type="submit">Rechercher</button>

    </div>

        

</form>

<a href="../controllers/home_controller.php">Retour</a>


    <script>

//bloque l'utilisateur de choisir le passé - on vous emmène où vous le voulez mais pas jusqu'à là quoi
document.addEventListener("DOMContentLoaded", function() {
    const startDate = document.getElementById("date_aller");
    const endDate = document.getElementById("date_retour");

    const todayStr = new Date().toISOString().split("T")[0];

    startDate.min = todayStr;
    endDate.min = todayStr;
});

//faire disparaitre date d'arrivée si l'utilisateur choisi aller-simple
function toggleRetourDate() {
    const flightType = document.getElementById("type_flight").value;
    const retourLabel = document.getElementById("retour-label");
    const retourInput = document.getElementById("date_retour");

    if (flightType === "2") { //aller simple -> non retour
        retourLabel.style.display = "none";
        retourInput.style.display = "none";
        retourInput.removeAttribute("required");
    } else {
            retourLabel.style.display = "";
            retourInput.style.display = "";
        }
    };
    toggleRetourDate();
    document.getElementById("type_flight").addEventListener("change", toggleRetourDate);

    function validateForm(form) {
        const departDate = form["date_aller"].value;
        const retourDate = form["date_retour"].value;
        const airportDepart = form["airport_depart"].value.trim();
        const airportArrive = form["airport_arrive"].value.trim();
        const guests = form["guests"].value;

        if (!departDate) {
            alert("Veuillez entrer une date de départ");
            return false;
        }

        if ( retourDate && (departDate > retourDate)){
            alert("Veuillez entrer les dates valides");
            return false;
        }
            
        if (form["type_flight"].value === "1") { // Aller-Retour
            if (!retourDate) {
                alert("Veuillez entrer une date de retour");
                return false;
            }
        }
        if (!airportDepart) {
            alert("Veuillez indiquer la ville de départ");
            return false;
        }
        if (!airportArrive) {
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

    <?php require_once __DIR__ . '/footer.php'; ?>
</body>
</html>
