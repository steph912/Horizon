<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Résultats des vols</title>
  <style>
    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0, 0, 0, 0.5);
    }

    .modal-content {
      background-color: #fff;
      margin: 10% auto;
      padding: 20px;
      border-radius: 8px;
      width: 80%;
      max-width: 400px;
      position: relative;
    }

    .close {
      position: absolute;
      top: 10px;
      right: 15px;
      font-size: 24px;
      font-weight: bold;
      cursor: pointer;
    }
  </style>

</head>

<body>
  <h1>Résultats des vols</h1>

  <?php if (empty($allerFlights)) { ?>
  <p>Aucun vol disponible </p>
  <?php } else { ?>
  <ul>
    <?php foreach ($allerFlights as $flight) { ?>
    <li> 
      <strong> <?= $flight['flight_company_name'] ?></strong></br>
      De <strong><?= htmlspecialchars($flight['depart_city']) ?></strong>
      à <strong> <?= htmlspecialchars($flight['arrive_city']) ?> </strong><br>

      Départ : <?= $flight['local_depart_time'] ?> - <?= $flight['depart_iata'] ?>  <br>
      Arrivée : <?= $flight['local_arrive_time'] ?> - <?= $flight['arrive_iata'] ?>  <br>
      Prix : <?= $flight['flight_price'] ?> €<br>

      <!-- si c'est un aller-retour -> rédiger vers la page de choisir un vol de retour -->
      <?php if ($_GET['type_flight'] === '1') { ?>
      <form action="flight_results_retour_controller.php" method="GET">
        <input type="hidden" name="aller_flight_id" value="<?= $flight['flight_id'] ?>">
        <button type="submit">Choisir ce vol</button>

        <button type="button" onclick="openModal('modal-<?= $flight['flight_id'] ?>')">Détails</button>

        <div id="modal-<?= $flight['flight_id'] ?>" class="modal">
          <div class="modal-content">
            <span class="close" onclick="closeModal('modal-<?= $flight['flight_id'] ?>')">&times;</span>
            <h2>Détails du vol</h2>
            <p><strong>Compagnie:</strong><?= $flight['flight_company_name'] ?></p>
            <p>De:<strong><?= htmlspecialchars($flight['depart_city']) ?></strong></p>
            <p>À:<strong><?= htmlspecialchars($flight['arrive_city']) ?> </strong> </p>
            <p><strong>Départ à : </strong> <?= $flight['local_depart_time'] ?> - <?= $flight['depart_iata'] ?></p>
            <p><strong>Arrivée à : </strong><?= $flight['local_arrive_time'] ?> - <?= $flight['arrive_iata'] ?></p>
            <p><strong>Durée: </strong><?= $flight['flight_duration'] ?></p>
            <p><strong>Prix:</strong><?= $flight['flight_price'] ?> €</p>
          </div>
        </div>


      </form>
      <?php } else { ?>

      <!-- sinon rédiger directement vers la réservation -->
      <form action="flight_book_controller.php" method="POST">
        <input type="hidden" name="flight_id" value="<?= $flight['flight_id'] ?>">
        <input type="hidden" name="guests" value="<?= $_GET['guests'] ?>">
         <input type="hidden" name="depart_iata" value="<?= $flight['depart_iata'] ?>">
        <input type="hidden" name="arrive_iata" value="<?= $flight['arrive_iata'] ?>">
        <button type="submit">Réserver ce vol</button>
      </form> 

        <button type="button" onclick="openModal('modal-<?= $flight['flight_id'] ?>')">Détails</button>

        <div id="modal-<?= $flight['flight_id'] ?>" class="modal">
          <div class="modal-content">
            <span class="close" onclick="closeModal('modal-<?= $flight['flight_id'] ?>')">&times;</span>
            <h2>Détails du vol</h2>
            <p><strong>Compagnie:</strong><?= $flight['flight_company_name'] ?></p>
            <p>De:<strong><?= htmlspecialchars($flight['depart_city']) ?></strong></p>
            <p>À:<strong><?= htmlspecialchars($flight['arrive_city']) ?> </strong> </p>
            <p><strong>Départ à : </strong> <?= $flight['local_depart_time'] ?> - <?= $flight['depart_iata'] ?></p>
            <p><strong>Arrivée à : </strong><?= $flight['local_arrive_time'] ?> - <?= $flight['arrive_iata'] ?></p>
            <p><strong>Durée: </strong><?= $flight['flight_duration'] ?></p>
            <p><strong>Prix:</strong><?= $flight['flight_price'] ?> €</p>
          </div>
        </div>

      
      <?php } ?>
    </li>
    <?php } ?>
  </ul>
  <?php } ?>
<a href="../controllers/home_controller.php">Retour</a>



  <script>
    function openModal(id) {
      document.getElementById(id).style.display = "block";
    }
    function closeModal(id) {
      document.getElementById(id).style.display = "none";
    }
    window.onclick = function (event) {
      const modals = document.querySelectorAll('.modal');
      modals.forEach(modal => {
        if (event.target === modal) modal.style.display = "none";
      });
    }
  </script>

</body>

</html>