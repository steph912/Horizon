<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Poster une offre</title>
</head>
<body>

<h1>Poster une offre</h1>

<div class="tabs">
  <div class="tab active" data-tab="flight">Vol</div>
  <div class="tab" data-tab="hotel">Hôtel</div>
  <div class="tab" data-tab="activity">Activité</div>
</div>

<div class="form-container">
  <!-- Formulaire Vol -->
  <form class="form-section active" id="flight" method="post" action="submit_offer.php">
    <input type="hidden" name="type" value="flight">
    <label>Nom de Vol :<br><input type="text" name="title" required></label><br><br> 
    <label>Ville de départ :<input type="text" name="departure_city" required></label>
    <label>Pays de départ :<input type="text" name="departure_country" required></label><br><br/>
    <label>Ville d’arrivée :<input type="text" name="arrival_city" required></label>
    <label>Pays d’arrivée :<input type="text" name="arrival_country" required></label><br><br/>
    <label>Départ (date + heure) :<br><input type="datetime-local" name="departure_datetime" required></label><br><br>
    <label>Arrivée (date + heure) :<br><input type="datetime-local" name="arrival_datetime" required></label><br><br>
    <label>Description :<br><textarea name="description"></textarea></label><br><br>
    <label>Prix :<br><input type="text" name="price" required></label><br><br>
    <button type="submit">Envoyer l’offre</button>
  </form>

  <!-- Formulaire Hôtel -->
  <form class="form-section" id="hotel" method="post" action="submit_offer.php">
    <input type="hidden" name="type" value="hotel">
    <label>Nom de l’hôtel :<br><input type="text" name="title" required></label><br><br>
    <label>Ville :<input type="text" name="city" required></label>
    <label>Pays :<input type="text" name="country" required></label><br><br/>
    <label>Nombre de nuits :<br><input type="number" name="duration" required></label><br><br>
    <label>Date de disponibilité :<br><input type="date" name="availability" required></label><br><br>
    <label>Description :<br><textarea name="description"></textarea></label><br><br>
    <label>Note (sur 5 étoiles) :<br><input type="number" name="rating" min="1" max="5" required></label><br><br>
    <label>Prix :<br><input type="text" name="price" required></label><br><br>
    <button type="submit">Envoyer l’offre</button>
  </form>

  <!-- Formulaire Activité -->
  <form class="form-section" id="activity" method="post" action="submit_offer.php">
    <input type="hidden" name="type" value="activity">
    <label>Nom de l’activité :<br><input type="text" name="title" required></label><br><br>
    <label>Ville :<input type="text" name="city" required></label>
    <label>Pays :<input type="text" name="country" required></label><br><br/>
    <label>Durée (en heures) :<br><input type="number" name="duration" required></label><br><br>
    <label>Date de l’activité :<br><input type="date" name="availability" required></label><br><br>
    <label>Description :<br><textarea name="description"></textarea></label><br><br>
    <label>Prix :<br><input type="text" name="price" required></label><br><br>
    <button type="submit">Envoyer l’offre</button>
  </form>
</div>
</body>
</html>
