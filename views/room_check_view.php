<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../public/css/home.css">
  <link rel="stylesheet" href="../public/css/header.css">
  <link rel="stylesheet" href="../public/css/footer.css">
    <style>
        .container {
            display: flex;
            gap: 20px;
        }
        .sidebar, .main {
            background: white;
            padding: 20px;
            border-radius: 8px;
        }
        .sidebar {
            flex: 1;
        }
        .main {
            flex: 2;
        }
        h4 {
            margin: 10px 0 5px;
        }
        hr {
            margin: 15px 0;
        }
        button, select {
            width: 100%;
            padding: 10px;
        }
        .hidden {
            display: none;
        }
        .room {
            margin-bottom: 20px;
        }
        .row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .col {
            flex: 1;
            min-width: 100px;
        }
    </style>
</head>

<body>
<?php require_once __DIR__ . '/header.php'; ?>
    <div class="container">
        <div class="sidebar">
            <h3>Your Reservation</h3>
            <hr>
            <form action="hotel_find_controller.php" method="post">
                <p>Check In:<?= $_SESSION['checkin_date'] ?? '' ?></p>
                <p>Check Out:<?= $_SESSION['checkout_date'] ?? '' ?></p>
                <p>Voyageurs :<?= $guests ?></p>
                <p>No. of Nights:<?= $total_night ?></p>
                <button type="submit">Edit Reservation</button>
            </form>

        </div>

        <div class="main">
            <?php if (!empty($rooms)) { ?>
            <h3>Choisir une chambre</h3>
            <hr>
            <form action="room_book_controller.php" method="POST">
                <?php foreach ($rooms as $room) { ?>
                <div class="room">
                    <h4><?= htmlspecialchars($room['room_name'] ?? 'Chambre sans nom') ?></h4>
                    <p>Occupation :<?= $room['room_occupancy'] ?></p>
                    <p>Description:<?= htmlspecialchars($room['room_description'] ?? 'Aucune description') ?></p>
                    <p>Prix : <?= $room['room_price'] ?>€/nuit</p>

                    <p><?= $room['available_rooms'] ?? 0 ?> Chambre(s) disponible(s)</p>

                    <?php 
                    $room_id = $room['room_id'] ?? 0;
                    $available_rooms = $room['available_rooms'] ?? 0;?>

                    <select name="room<?= $room_id ?>" onchange="selection(<?= $room_id ?>)">
                        <option value="0">0</option>

                        <?php for ($i = 1; $i <= $available_rooms; $i++) { ?>
                        <option value="<?= $i ?>">
                            <?= $i ?>
                        </option>
                        <?php } ?>
                    </select>
                    <!-- Exemple : Data envoyées par POST : -->
                    <!--
                    [ 'room1' => '2',
                      'room2' => '0',
                    ]  -->
                    
                </div>
                
                <?php } ?>

                <button id="roomselected" class="hidden" type="submit">Réserver</button>
            </form>
            <?php } ?>
        </div>
    </div>

    <!-- make sure user select before réserver -->
    <script>
        function selection(id) {
            document.getElementById('roomselected').classList.remove('hidden');
        }
    </script>
    <?php require_once __DIR__ . '/footer.php'; ?>
</body>

</html>