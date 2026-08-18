<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Choisir une chambre</title>
  <link rel="stylesheet" href="/horizon/public/css/home.css" />
  <link rel="stylesheet" href="/horizon/public/css/header.css" />
  <link rel="stylesheet" href="/horizon/public/css/footer.css" />
  <link rel="stylesheet" href="/horizon/public/css/room_check.css"/>

</head>

<body>
  <?php require_once __DIR__ . '/header.php'; ?>

  <div class="main-container">
    <div class="sidebar">
      <h3>Your Reservation</h3>
      <hr />
      <div class="form">
        <form action="/horizon/controllers/hotel_find_controller.php" method="post">
          <p>Check In: <?= $_SESSION['checkin_date'] ?? '' ?></p>
          <p>Check Out: <?= $_SESSION['checkout_date'] ?? '' ?></p>
          <p>Voyageurs : <?= $guests ?></p>
          <p>No. of Nights: <?= $total_night ?></p>
          <button type="submit">Edit Reservation</button>
        </form>
        <br />
        <button type="button" onclick="window.location.href='../controllers/hotel_results_controller.php'">Retour</button>
      </div>
    </div>

    <div class="main">
      <h2>🏨 Options de chambres disponibles</h2>
      <div class="room-selection-container">
        <?php foreach ($combinations as $index => $combo) { ?>
          <div class="room-card">
            <h3>Option <?= $index + 1 ?></h3>

            <div class="room-details">
              <?php foreach ($combo as $group) {
                $room = $group['room'];
                $count = $group['count'];
              ?>
                <div class="room-info">
                  <p><strong><?= htmlspecialchars($room['room_name']) ?></strong> × <?= $count ?></p>
                  <p>Occupation : <?= $room['room_occupancy'] ?> pers.</p>
                  <p><?= htmlspecialchars($room['room_description']) ?></p>
                  <p><strong><?= $room['room_price'] ?> €</strong> / nuit</p>
                </div>
              <?php } ?>
            </div>

            <form action="/horizon/controllers/room_book_controller.php" method="POST" class="booking-form">
              <?php foreach ($combo as $group) { ?>
                <input type="hidden" name="room<?= $group['room']['room_id'] ?>" value="<?= $group['count'] ?>">
              <?php } ?>
              <button class="cta-button" type="submit">Réserver cette option</button>
            </form>
          </div>
        <?php } ?>
      </div>
    </div>
  </div>

  <?php require_once __DIR__ . '/footer.php'; ?>
</body>

</html>