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
  <form method="POST" action="">
    <div class="inline-group">
      <label>Pays de départ :
        <select name="vol_country_id" onchange="this.form.submit()" required>
          <option value="">-- Pays --</option>
          <?php foreach ($countries as $c): ?>
            <option value="<?= $c['country_id'] ?>" <?= ($vol_country_id == $c['country_id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($c['country_name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </label>

      <label>Pays d’arrivée :
        <select name="arrival_country_id" onchange="this.form.submit()" required>
          <option value="">-- Pays --</option>
          <?php foreach ($countries as $c): ?>
            <option value="<?= $c['country_id'] ?>" <?= ($arrival_country_id == $c['country_id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($c['country_name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </label>
    </div>
  </form>

  <form method="POST" action="../controllers/company_add_offer_controller.php">
    <input type="hidden" name="type" value="flight">
    <input type="hidden" name="vol_country_id" value="<?= $vol_country_id ?>">
    <input type="hidden" name="arrival_country_id" value="<?= $arrival_country_id ?>">

    <div class="inline-group">
      <label>Ville de départ :
        <select name="city_depart_id" required>
          <option value="">-- Ville --</option>
          <?php foreach ($vol_cities as $city): ?>
            <option value="<?= $city['city_id'] ?>" <?= ($city['city_id'] == $city_depart_id) ? 'selected' : '' ?>>
              <?= htmlspecialchars($city['city_name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </label>

      <label>Ville d’arrivée :
        <select name="city_arrive_id" required>
          <option value="">-- Ville --</option>
          <?php foreach ($arrival_cities as $city): ?>
            <option value="<?= $city['city_id'] ?>" <?= ($city['city_id'] == $city_arrive_id) ? 'selected' : '' ?>>
              <?= htmlspecialchars($city['city_name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </label>
    </div>

    <label>Compagnie :
      <select name="flight_company_name" required>
        <option value="">-- Compagnie --</option>
        <?php foreach ($flightCompanies as $fc): ?>
          <option value="<?= htmlspecialchars($fc['flight_company_name']) ?>" <?= ($fc['flight_company_name'] == $flight_company_name) ? 'selected' : '' ?>>
            <?= htmlspecialchars($fc['flight_company_name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </label><br>

    <label>Départ : <input type="datetime-local" name="flight_depart_time" value="<?= $flight_depart_time ?>" required></label><br>
    <label>Arrivée : <input type="datetime-local" name="flight_arrive_time" value="<?= $flight_arrive_time ?>" required></label><br>
    <label>Capacité : <input type="number" name="flight_capacity" value="<?= $flight_capacity ?>" min="1" max="300" required></label><br>

    <button type="submit">Envoyer l'offre</button>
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

<script>
  const popupMessage = <?= json_encode($popupMessage) ?>;
  const popupType = <?= json_encode($popupType) ?>;
</script>


<?php require_once __DIR__ . '/footer.php'; ?>
</body>
</html>