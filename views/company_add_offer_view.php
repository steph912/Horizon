<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Poster une offre</title>
  <link rel="stylesheet" href="/horizon/public/css/company_style.css">
  <link rel="stylesheet" href="/horizon/public/css/footer.css">
  <link rel="stylesheet" href="/horizon/public/css/header.css">

</head>

<body>

<script>
  const popupMessage = <?= json_encode($popupMessage) ?>;
  const popupType = <?= json_encode($popupType) ?>;
  const airportsByCity = <?= json_encode($airports_by_city) ?>;
</script>

<?php require_once __DIR__ . '/company_header.php'; ?>
<script src="/horizon/public//js/script.js"></script>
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
  <form method="POST" action="/horizon/controllers/company_add_offer_controller.php">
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
  <form method="POST" action="/horizon/controllers/company_add_offer_controller.php">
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
  <form method="POST" action="/horizon/controllers/company_add_offer_controller.php" enctype="multipart/form-data">
    <input type="hidden" name="type" value="activity">

    <label>Ville :
      <select name="city_id" required>
        <option value="">-- Ville --</option>
        <?php foreach ($activity_cities as $city): ?>
          <option value="<?= $city['city_id'] ?>"><?= htmlspecialchars($city['city_name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label><br>

    <label>Nom : <input type="text" name="activity_name" required></label><br>
    <label>Description : <br><textarea name="description"></textarea></label><br>
    <label>Réservable :
      <select name="is_reservable" required>
        <option value="1">Oui</option>
        <option value="0">Non</option>
      </select>
    </label><br>
    <label>Type :
      <select name="activity_type" required>
        <option value="venue">Lieu</option>
        <option value="scheduled_event">Événement programmé</option>
        <option value="flexible">Flexible</option>
      </select>
    </label><br>
    <label>Prix : <input type="number" name="price" min="0" required></label><br>
    <label>Disponible :
      <select name="availability" required>
        <option value="1">Oui</option>
        <option value="0">Non</option>
      </select>
    </label><br>

    <label>Thèmes :
      <select name="themes[]" multiple required>
        <?php foreach ($themes as $theme): ?>
          <option value="<?= $theme['theme_id'] ?>"><?= htmlspecialchars($theme['theme_name']) ?></option>
        <?php endforeach; ?>
      </select>
      <small>(Ctrl+clic pour sélectionner plusieurs)</small>
    </label><br>

    <label>Image principale :
      <input type="file" name="activity_image" accept="image/*" required>
    </label><br>

    <h3>Créneaux horaires (timeslots)</h3>
    <div id="timeslots-container">
      <div class="timeslot-block" style="border:1px solid #ccc; padding:10px; margin:10px 0;">
        <label>Jour de la semaine (0=Dim, 6=Sam) : <input type="number" name="timeslots[0][day_of_week]" min="0" max="6" required></label><br>
        <label>Heure de début : <input type="time" name="timeslots[0][start_time]" required></label><br>
        <label>Heure de fin : <input type="time" name="timeslots[0][end_time]"></label><br>
        <label>Durée (minutes) : <input type="number" name="timeslots[0][duration_minutes]"></label><br>
        <label>Capacité : <input type="number" name="timeslots[0][capacity]"></label><br>
        <label>Note : <input type="text" name="timeslots[0][note]"></label><br>
        <div style="clear:both"></div>
      </div>
    </div>
    <button type="button" onclick="addTimeslotBlock()">Ajouter un créneau</button>
    <br><br>
    <button type="submit">Ajouter l'activité</button>
  </form>
</div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
</body>
</html>