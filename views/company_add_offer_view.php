<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Poster une offre</title>
  <link rel="stylesheet" href="../public/css/company_style.css">
  <link rel="stylesheet" href="../public/css/company_header.css">
    <link rel="stylesheet" href="../public/css/footer.css">
</head>

<body>

<script>
  const popupMessage = <?= json_encode($popupMessage) ?>;
  const popupType = <?= json_encode($popupType) ?>;
  const airportsByCity = <?= json_encode($airports_by_city) ?>;
</script>

<?php require_once __DIR__ . '/company_header.php'; ?>
<script src="../public//js/script.js"></script>
<div class = "main-container">
<div id="popup-message"></div>

<h1>Poster une offre</h1>

<div class="tabs">
  <div class="tab" id="tab-hotel" onclick="showTab('hotel')">Hôtel</div>
  <div class="tab" id="tab-vol" onclick="showTab('vol')">Vol</div>
  <div class="tab" id="tab-activity" onclick="showTab('activity')">Activité</div>
</div>

<!-- HOTEL -->
<div class="form-section" id="hotel">
  <h2>Hôtel</h2>
  <!-- Formulaire d'ajout d'hôtel -->
  <form method="POST" action="../controllers/company_add_offer_controller.php">
    <input type="hidden" name="type" value="hotel_with_rooms">
    <label>Nom : <input type="text" name="hotel_name" required></label><br>
    <label>Disponible :
      <select name="hotel_availability" required>
        <option value="1">Oui</option>
        <option value="0">Non</option>
      </select>
    </label><br>
    <label>Type : <input type="text" name="hotel_type" required></label><br>
    <label>Capacité : <input type="number" name="hotel_capacity" min="1" required></label><br>
    <label>Note (1-5) : <input type="number" name="hotel_rating" min="1" max="5" required></label><br>
    <label>Description : <br><textarea name="hotel_description"></textarea></label><br>
    <label>Prix/nuit : <input type="number" name="hotel_price" min="0" required></label><br>
    <label>Ville :
      <select name="city_id" required>
        <option value="">-- Ville --</option>
        <?php foreach ($hotel_cities as $city): ?>
          <option value="<?= $city['city_id'] ?>"><?= htmlspecialchars($city['city_name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label><br>

    <h3>Chambres</h3>
    <div id="rooms-container">
      <div class="room-block">
        <label>Nombre total de chambres : <input type="number" name="rooms[0][total_room]" min="1" required></label><br>
        <label>Occupation max : <input type="number" name="rooms[0][room_occupancy]" min="1" required></label><br>
        <label>Nom de la chambre : <input type="text" name="rooms[0][room_name]" required></label><br>
        <label>Description : <input type="text" name="rooms[0][room_description]"></label><br>
        <label>Prix : <input type="number" name="rooms[0][room_price]" min="0" required></label><br>
      </div>
    </div>
    <button type="button" onclick="addRoomBlock()">Ajouter un type de chambre supplémentaire</button>
    <br><br>
    <button type="submit">Ajouter l'hôtel et ses chambres</button>
  </form>
</div>    

<!-- VOL -->
<div class="form-section" id="vol">
  <h2>Vol</h2>
  <form method="POST" action="../controllers/company_add_offer_controller.php">
    <input type="hidden" name="type" value="flight">
    <label>Numéro de vol : <input type="text" name="flight_number" required></label><br>
    <label>Départ : <input type="datetime-local" name="flight_depart_time" required></label><br>
    <label>Arrivée : <input type="datetime-local" name="flight_arrive_time" required></label><br>
    <label>Ville de départ :
      <select name="city_depart_id" id="city_depart_id" required>
        <?php foreach ($flight_cities as $city): ?>
          <option value="<?= $city['city_id'] ?>"><?= htmlspecialchars($city['city_name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label><br>
    <label>Aéroport de départ :
      <select name="airport_depart_id" id="airport_depart_id" required>
        <option value="">-- Sélectionnez une ville d'abord --</option>
      </select>
    </label><br>
    <label>Ville d'arrivée :
      <select name="city_arrive_id" id="city_arrive_id" required>
        <?php foreach ($flight_cities as $city): ?>
          <option value="<?= $city['city_id'] ?>"><?= htmlspecialchars($city['city_name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label><br>
    <label>Aéroport d'arrivée :
      <select name="airport_arrive_id" id="airport_arrive_id" required>
        <option value="">-- Sélectionnez une ville d'abord --</option>
      </select>
    </label><br>
    <label>Compagnie :
      <select name="flight_company_id" required>
        <?php foreach ($flight_companies as $company): ?>
          <option value="<?= $company['flight_company_id'] ?>"><?= htmlspecialchars($company['flight_company_name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label><br>
    <label>Disponibilité :
      <select name="flight_availability" required>
        <option value="1">Oui</option>
        <option value="0">Non</option>
      </select>
    </label><br>
    <label>Capacité : <input type="number" name="flight_capacity" min="1" required></label><br>
    <label>Prix : <input type="number" name="flight_price" min="0" required></label><br>
    <button type="submit">Ajouter le vol</button>
  </form>
</div>

<!-- ACTIVITÉ -->
<div class="form-section" id="activity">
  <h2>Activité</h2>
  <form method="POST" action="">
    <label>Pays :
      <select name="activity_country_id" onchange="this.form.submit()" required>
        <option value="">-- Pays --</option>
        <?php foreach ($countries as $c): ?>
          <option value="<?= $c['country_id'] ?>" <?= ($activity_country_id == $c['country_id']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($c['country_name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label>
  </form>

  <form method="POST" action="../controllers/company_add_offer_controller.php">
    <input type="hidden" name="type" value="activity">
    <input type="hidden" name="activity_country_id" value="<?= $activity_country_id ?>">

    <label>Ville :
      <select name="city_id" required>
        <option value="">-- Ville --</option>
        <?php foreach ($activity_cities as $city): ?>
          <option value="<?= $city['city_id'] ?>"><?= htmlspecialchars($city['city_name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label><br>

    <label>Nom : <input type="text" name="activity_name" required></label><br>
    <label>Description : <br><textarea name="activity_description"></textarea></label><br>
    <label>Début : <input type="datetime-local" name="activity_start_time" required></label><br>
    <label>Fin : <input type="datetime-local" name="activity_end_time"></label><br>
    <label>Prix : <input type="text" name="activity_price" required></label><br>

    <button type="submit">Envoyer l'offre</button>
  </form>
</div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
</body>
</html>