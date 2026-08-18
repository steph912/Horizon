<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Résultats des vols</title>

<link rel="stylesheet" href="/horizon/public/css/header.css">
<link rel="stylesheet" href="/horizon/public/css/footer.css">
    <link rel="stylesheet" href="/horizon/public/css/flight_results.css">


</head>
<body>
<?php require_once __DIR__ . '/header.php'; ?>
<div class="skybg">
<h1>Résultats des vols <?= $isRetour ? '- Retour' : '' ?></h1>

  <div class="progress-bar" aria-label="Progression de la réservation de vol">
    <div class="progress-step <?= !$isRetour ? 'active' : 'completed' ?>">Vol Aller</div>
    <div class="progress-step <?= $isRetour ? 'active' : '' ?>">Vol Retour</div>
  </div>

<?php if (empty($flights)) { ?>
  <p>Aucun vol disponible</p>
<?php } else { ?>
  <ul>
    <?php foreach ($flights as $flight) { ?>
      <li class="flight-card">
        <div class="flight-info">
          <div class="flight-time"><?= $flight['local_depart_time'] ?> — <?= $flight['local_arrive_time'] ?></div>
          <div class="flight-meta">
              <?= $flight['depart_iata'] ?> → <?= $flight['arrive_iata'] ?> <br>
              Durée : <?= $flight['flight_duration'] ?> <br>
              Prix : <?= $flight['flight_price'] ?> €<br>
              Compagnie : <?= $flight['flight_company_name'] ?>
          </div>
          <button class="details-btn" onclick="openModal('modal-<?= $flight['flight_id'] ?>')">Détails</button>
        </div>

        <div id="modal-<?= $flight['flight_id'] ?>" class="modal">
          <div class="modal-content">
            <span class="close" onclick="closeModal('modal-<?= $flight['flight_id'] ?>')">&times;</span>
            <h2>Détails du vol</h2>
            <p><strong>Compagnie:</strong> <?= $flight['flight_company_name'] ?></p>
            <p>De: <strong><?= htmlspecialchars($flight['depart_city']) ?></strong></p>
            <p>À: <strong><?= htmlspecialchars($flight['arrive_city']) ?></strong></p>
            <p><strong>Départ à :</strong> <?= $flight['local_depart_time'] ?> - <?= $flight['depart_iata'] ?></p>
            <p><strong>Arrivée à :</strong> <?= $flight['local_arrive_time'] ?> - <?= $flight['arrive_iata'] ?></p>
            <p><strong>Durée :</strong> <?= $flight['flight_duration'] ?></p>
            <p><strong>Prix :</strong> <?= $flight['flight_price'] ?> €</p>
          </div>
        </div>

        <?php if (!$isRetour) { ?>
          <?php if ($_GET['type_flight'] === '1') { ?>
            <!-- Aller-Retour: Choisir aller -->
            <form action="/horizon/controllers/flight_results_controller.php" method="GET">
              <input type="hidden" name="aller_flight_id" value="<?= $flight['flight_id'] ?>">
              <input type="hidden" name="type_flight" value="1">
              <button class="details-btn1" type="submit">Choisir ce vol</button>
            </form>
          <?php } else { ?>
            <!-- Aller-simple : rédiger directement vers booking-->
            <form action="/horizon/controllers/flight_book_controller.php" method="POST">
              <input type="hidden" name="flight_id" value="<?= $flight['flight_id'] ?>">
              <input type="hidden" name="guests" value="<?= $_GET['guests'] ?>">
              <button class="details-btn1" type="submit">Réserver ce vol</button>
            </form>
          <?php } ?>
        <?php } else { ?>
          <!-- Aller-Retour: Choisir retour -> puis aller vers booking -->
          <form action="/horizon/controllers/flight_book_controller.php" method="POST">
            <input type="hidden" name="aller_flight_id" value="<?= $_GET['aller_flight_id'] ?>">
            <input type="hidden" name="retour_flight_id" value="<?= $flight['flight_id'] ?>">
            <input type="hidden" name="guests" value="<?= $guests ?>">
            <button class="details-btn1" type="submit">Réserver ce voyage Aller-Retour</button>
          </form>
        <?php } ?>
      </li>
    <?php } ?>
  </ul>
<?php } ?>
        </div>
<?php require_once __DIR__ . '/footer.php'; ?>
<script>
  function openModal(id) {
    document.getElementById(id).style.display = "block";
  }
  function closeModal(id) {
    document.getElementById(id).style.display = "none";
  }
  window.onclick = function(event) {
    document.querySelectorAll('.modal').forEach(modal => {
      if (event.target === modal) modal.style.display = "none";
    });
  };

    window.flightStep = <?= $isRetour ? 2 : 1 ?>;

    document.addEventListener('DOMContentLoaded', () => {
  updateProgressBar(window.flightStep);
});

function updateProgressBar(step) {
  const steps = document.querySelectorAll('.progress-step');
  steps.forEach((el, index) => {
    el.classList.remove('active', 'completed');
    if (index < step - 1) el.classList.add('completed');
    else if (index === step - 1) el.classList.add('active');
  });
}

</script>
