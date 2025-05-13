<?php
require_once '../models/connection_db_model.php';
require_once '../models/company_add_offer_model.php';

$countries = getCountries($db);
$flightCompanies = getFlightCompanies($db);
$hotels = getHotels($db);

// Vol
$vol_country_id = $_POST['vol_country_id'] ?? null;
$city_depart_id = $_POST['city_depart_id'] ?? null;
$arrival_country_id = $_POST['arrival_country_id'] ?? null;
$city_arrive_id = $_POST['city_arrive_id'] ?? null;
$flight_company_name = $_POST['flight_company_name'] ?? null;
$flight_depart_time = $_POST['flight_depart_time'] ?? null;
$flight_arrive_time = $_POST['flight_arrive_time'] ?? null;
$flight_capacity = $_POST['flight_capacity'] ?? null;
$vol_cities = $vol_country_id ? getCitiesByCountry($db, $vol_country_id) : [];
$arrival_cities = $arrival_country_id ? getCitiesByCountry($db, $arrival_country_id) : [];

// Hotel
$hotel_country_id = $_POST['hotel_country_id'] ?? null;
$hotel_cities = $hotel_country_id ? getCitiesByCountry($db, $hotel_country_id) : [];

// Activity
$activity_country_id = $_POST['activity_country_id'] ?? null;
$activity_cities = $activity_country_id ? getCitiesByCountry($db, $activity_country_id) : [];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Poster une offre</title>
</head>
<body>
<h1>Poster une offre</h1>

<!-- VOL -->
<h2>Vol</h2>
<form method="POST" action="">
  <input type="hidden" name="arrival_country_id" value="<?= $arrival_country_id ?>">
  <input type="hidden" name="city_arrive_id" value="<?= $city_arrive_id ?>">
  <input type="hidden" name="flight_company_name" value="<?= $flight_company_name ?>">
  <input type="hidden" name="flight_depart_time" value="<?= $flight_depart_time ?>">
  <input type="hidden" name="flight_arrive_time" value="<?= $flight_arrive_time ?>">
  <input type="hidden" name="flight_capacity" value="<?= $flight_capacity ?>">

  <div class="inline-group">
    <label>Pays de départ :
      <select name="vol_country_id" onchange="this.form.submit()">
        <option value="">-- Pays --</option>
        <?php foreach ($countries as $c): ?>
          <option value="<?= $c['country_id'] ?>" <?= ($vol_country_id == $c['country_id']) ? 'selected' : '' ?>><?= htmlspecialchars($c['country_name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
  </div>
</form>

<form method="POST" action="">
  <input type="hidden" name="vol_country_id" value="<?= $vol_country_id ?>">
  <input type="hidden" name="city_depart_id" value="<?= $city_depart_id ?>">
  <input type="hidden" name="flight_company_name" value="<?= $flight_company_name ?>">
  <input type="hidden" name="flight_depart_time" value="<?= $flight_depart_time ?>">
  <input type="hidden" name="flight_arrive_time" value="<?= $flight_arrive_time ?>">
  <input type="hidden" name="flight_capacity" value="<?= $flight_capacity ?>">

  <div class="inline-group">
    <label>Pays d’arrivée :
      <select name="arrival_country_id" onchange="this.form.submit()">
        <option value="">-- Pays --</option>
        <?php foreach ($countries as $c): ?>
          <option value="<?= $c['country_id'] ?>" <?= ($arrival_country_id == $c['country_id']) ? 'selected' : '' ?>><?= htmlspecialchars($c['country_name']) ?></option>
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
          <option value="<?= $city['city_id'] ?>" <?= ($city['city_id'] == $city_depart_id) ? 'selected' : '' ?>><?= htmlspecialchars($city['city_name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Ville d’arrivée :
      <select name="city_arrive_id" required>
        <option value="">-- Ville --</option>
        <?php foreach ($arrival_cities as $city): ?>
          <option value="<?= $city['city_id'] ?>" <?= ($city['city_id'] == $city_arrive_id) ? 'selected' : '' ?>><?= htmlspecialchars($city['city_name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
  </div>

  <label>Compagnie :
    <select name="flight_company_name" required>
      <?php foreach ($flightCompanies as $fc): ?>
        <option value="<?= htmlspecialchars($fc['flight_company_name']) ?>" <?= ($fc['flight_company_name'] == $flight_company_name) ? 'selected' : '' ?>><?= htmlspecialchars($fc['flight_company_name']) ?></option>
      <?php endforeach; ?>
    </select>
  </label><br>

  <label>Départ : <input type="datetime-local" name="flight_depart_time" value="<?= $flight_depart_time ?>" required></label><br>
  <label>Arrivée : <input type="datetime-local" name="flight_arrive_time" value="<?= $flight_arrive_time ?>" required></label><br>
  <label>Capacité : <input type="number" name="flight_capacity" value="<?= $flight_capacity ?>" min="1" max="300" required></label><br>

  <button type="submit">Envoyer l'offre</button>
</form>

<!-- HOTEL -->
<h2>Hôtel</h2>
<form method="POST" action="">
  <div class="inline-group">
    <label>Pays :
      <select name="hotel_country_id" onchange="this.form.submit()">
        <option value="">-- Pays --</option>
        <?php foreach ($countries as $c): ?>
          <option value="<?= $c['country_id'] ?>" <?= ($hotel_country_id == $c['country_id']) ? 'selected' : '' ?>><?= htmlspecialchars($c['country_name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
  </div>
</form>

<form method="POST" action="../controllers/company_add_offer_controller.php">
  <input type="hidden" name="type" value="hotel">
  <input type="hidden" name="hotel_country_id" value="<?= $hotel_country_id ?>">

  <div class="inline-group">
    <label>Ville :
      <select name="city_id" required>
        <option value="">-- Ville --</option>
        <?php foreach ($hotel_cities as $city): ?>
          <option value="<?= $city['city_id'] ?>"><?= htmlspecialchars($city['city_name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
  </div>

  <label>Nom : <input type="text" name="hotel_name" required></label><br>
  <label>Type : <input type="text" name="hotel_type" required></label><br>
  <label>Description : <br><textarea name="hotel_description"></textarea></label><br>
  <label>Note : <input type="number" name="hotel_category" min="1" max="5" required></label><br>
  <label>Prix/nuit : <input type="text" name="hotel_price" required></label><br>

  <button type="submit">Envoyer l'offre</button>
</form>

<!-- ACTIVITE -->
<h2>Activité</h2>
<form method="POST" action="">
  <div class="inline-group">
    <label>Pays :
      <select name="activity_country_id" onchange="this.form.submit()">
        <option value="">-- Pays --</option>
        <?php foreach ($countries as $c): ?>
          <option value="<?= $c['country_id'] ?>" <?= ($activity_country_id == $c['country_id']) ? 'selected' : '' ?>><?= htmlspecialchars($c['country_name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
  </div>
</form>

<form method="POST" action="../controllers/company_add_offer_controller.php">
  <input type="hidden" name="type" value="activity">
  <input type="hidden" name="activity_country_id" value="<?= $activity_country_id ?>">

  <div class="inline-group">
    <label>Ville :
      <select name="city_id" required>
        <option value="">-- Ville --</option>
        <?php foreach ($activity_cities as $city): ?>
          <option value="<?= $city['city_id'] ?>"><?= htmlspecialchars($city['city_name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
  </div>

  <label>Nom : <input type="text" name="activity_name" required></label><br>
  <label>Description : <br><textarea name="activity_description"></textarea></label><br>
  <label>Début : <input type="datetime-local" name="activity_start_time" required></label><br>
  <label>Fin : <input type="datetime-local" name="activity_end_time"></label><br>
  <label>Prix : <input type="text" name="activity_price" required></label><br>

  <button type="submit">Envoyer l'offre</button>
</form>
</body>
</html>
