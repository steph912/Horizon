<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Résultats des vols</title>
<link rel="stylesheet" href="../public/css/header.css">
<link rel="stylesheet" href="../public/css/footer.css">
<style>
  /* Progress bar container */
  .progress-bar {
    display: flex;
    justify-content: space-between;
    max-width: 350px;
    margin: 20px auto 40px;
    padding: 0 20px;
    position: relative;
  }
  .progress-bar::after {
    content: '';
    position: absolute;
    top: 18px;
    left: 20px;
    right: 20px;
    height: 4px;
    background: #ccc;
    border-radius: 2px;
    z-index: 1;
  }
  .progress-step {
    flex: 1;
    text-align: center;
    font-weight: bold;
    color: #555;
    position: relative;
    z-index: 3;
  }
  .progress-step::before {
    content: '';
    display: block;
    margin: 0 auto 10px;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    border: 2px solid #ccc;
    background: white;
    transition: border-color 0.3s, background-color 0.3s;
  }
  .progress-step.active {
    color: #ffc107;
  }
  .progress-step.active::before {
    border-color: #ffc107;
    background-color: #ffc107;
    box-shadow: 0 0 8px #ffc107aa;
  }
  /* .progress-step.completed {
    color: #28a745;
  }
  .progress-step.completed::before {
    border-color: #28a745;
    background-color: #28a745;
    box-shadow: 0 0 8px #28a745cc;
  } */

   /* Modal base styles */
.modal {
  display: none; /* hidden by default */
  position: fixed;
  z-index: 10;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  overflow: auto;
  background-color: rgba(0, 0, 0, 0.5); /* semi-transparent black */
}

/* Modal content box */
.modal-content {
  background-color: #fff;
  margin: 10% auto;
  padding: 20px;
  border-radius: 10px;
  width: 90%;
  max-width: 500px;
  position: relative;
}

/* Close button */
.modal .close {
  position: absolute;
  top: 10px;
  right: 15px;
  font-size: 28px;
  font-weight: bold;
  color: #aaa;
  cursor: pointer;
}
.modal .close:hover,
.modal .close:focus {
  color: #000;
}

</style>
</head>
<body>
<?php require_once __DIR__ . '/header.php'; ?>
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
      <li>
        <strong><?= $flight['flight_company_name'] ?></strong><br>
        De <strong><?= htmlspecialchars($flight['depart_city']) ?></strong>
        à <strong><?= htmlspecialchars($flight['arrive_city']) ?></strong><br>

        Départ : <?= $flight['local_depart_time'] ?> - <?= $flight['depart_iata'] ?><br>
        Arrivée : <?= $flight['local_arrive_time'] ?> - <?= $flight['arrive_iata'] ?><br>
        Prix : <?= $flight['flight_price'] ?> €<br>

        <button type="button" onclick="openModal('modal-<?= $flight['flight_id'] ?>')">Détails</button>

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
            <form action="flight_results_controller.php" method="GET">
              <input type="hidden" name="aller_flight_id" value="<?= $flight['flight_id'] ?>">
              <input type="hidden" name="type_flight" value="1">
              <button type="submit">Choisir ce vol</button>
            </form>
          <?php } else { ?>
            <!-- Aller-simple : rédiger directement vers booking-->
            <form action="flight_book_controller.php" method="POST">
              <input type="hidden" name="flight_id" value="<?= $flight['flight_id'] ?>">
              <input type="hidden" name="guests" value="<?= $_GET['guests'] ?>">
              <button type="submit">Réserver ce vol</button>
            </form>
          <?php } ?>
        <?php } else { ?>
          <!-- Aller-Retour: Choisir retour -> puis aller vers booking -->
          <form action="flight_book_controller.php" method="POST">
            <input type="hidden" name="aller_flight_id" value="<?= $_GET['aller_flight_id'] ?>">
            <input type="hidden" name="retour_flight_id" value="<?= $flight['flight_id'] ?>">
            <input type="hidden" name="guests" value="<?= $guests ?>">
            <button type="submit">Réserver ce voyage Aller-Retour</button>
          </form>
        <?php } ?>
      </li>
    <?php } ?>
  </ul>
<?php } ?>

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
