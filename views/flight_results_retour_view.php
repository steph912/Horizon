<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultats des vols retour</title>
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
    <h1>Résultats des vols - Retour</h1>

    <?php if (empty($retourFlights)) { ?>
        <p>Aucun vol disponible </p>
    <?php } else { ?>
        <ul>
            <?php foreach ($retourFlights as $flight) { ?>
                <li>  
                    <strong> <?= $flight['flight_company_name'] ?></strong></br>
                    De <strong><?= htmlspecialchars($flight['depart_city']) ?></strong>
                    à <strong> <?= htmlspecialchars($flight['arrive_city']) ?> </strong><br>

                    Départ : <?= $flight['local_depart_time'] ?> - <?= $flight['depart_iata'] ?>  <br>
                    Arrivée : <?= $flight['local_arrive_time'] ?> - <?= $flight['arrive_iata'] ?>  <br>
                    Prix : <?= $flight['flight_price'] ?> €<br>
    
                   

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

                    <form action="flight_book_controller.php" method="POST">
                        <input type="hidden" name="aller_flight_id" value="<?= $_GET['aller_flight_id'] ?>">
                        <input type="hidden" name="retour_flight_id" value="<?= $flight['flight_id'] ?>">
                        <input type="hidden" name="depart_iata" value="<?= $flight['depart_iata'] ?>">
                        <input type="hidden" name="arrive_iata" value="<?= $flight['arrive_iata'] ?>">
                        <input type="hidden" name="guests" value="<?= $guests ?>">
                        <button type="submit">Réserver ce voyage Aller-Retour</button>
                    </form>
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
