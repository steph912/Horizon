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
    <label>Pays + Ville (départ) :<br><input type="text" name="location" required></label><br><br>
    <label>Pays + Ville (arrivée)<br><input type="text" name="location" required></label><br><br>
    <label>Départ (date + heure) :<br><input type="datetime-local" name="departure" required></label><br><br>
    <label>Arrivée (date + heure) :<br><input type="datetime-local" name="arrival" required></label><br><br>
    <label>Description (compagnie, escale...) :<br><textarea name="description"></textarea></label><br><br>
    <label>Prix + Moyens de paiement :<br><input type="text" name="price" required></label><br><br>
    <button type="submit">Envoyer l’offre</button>
  </form>

  <!-- Formulaire Hôtel -->
  <form class="form-section" id="hotel" method="post" action="submit_offer.php">
    <input type="hidden" name="type" value="hotel">
    <label>Nom de l’hôtel :<br><input type="text" name="title" required></label><br><br>
    <label>Pays + Ville :<br><input type="text" name="location" required></label><br><br>
    <label>Nombre de nuits :<br><input type="number" name="duration" required></label><br><br>
    <label>Date de disponibilité :<br><input type="date" name="availability" required></label><br><br>
    <label>Description (étoiles, équipements...) :<br><textarea name="description"></textarea></label><br><br>
    <label>Prix + Moyens de paiement :<br><input type="text" name="price" required></label><br><br>
    <button type="submit">Envoyer l’offre</button>
  </form>

  <!-- Formulaire Activité -->
  <form class="form-section" id="activity" method="post" action="submit_offer.php">
    <input type="hidden" name="type" value="activity">
    <label>Nom de l’activité :<br><input type="text" name="title" required></label><br><br>
    <label>Pays + Ville :<br><input type="text" name="location" required></label><br><br>
    <label>Durée (en heures) :<br><input type="number" name="duration" required></label><br><br>
    <label>Date de l’activité :<br><input type="date" name="availability" required></label><br><br>
    <label>Description (lieu, encadrement, équipement...) :<br><textarea name="description"></textarea></label><br><br>
    <label>Prix + Moyens de paiement :<br><input type="text" name="price" required></label><br><br>
    <button type="submit">Envoyer l’offre</button>
  </form>
</div>
</body>
</html>
