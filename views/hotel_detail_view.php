<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../public/css/home.css">
  <link rel="stylesheet" href="../public/css/header.css">
  <link rel="stylesheet" href="../public/css/footer.css">
  <link rel="stylesheet" href="../public/css/hotel_detail.css">
</head>
<body>
<?php require_once __DIR__ . '/header.php'; ?>
<?php include __DIR__ . '/infoUser_section.php' ?>

<h1><?= $hotel['hotel_name'] ?></h1>

<div class = "main-container">
<?php if ($hotel) { ?>
    <p>Description : <?= $hotel['hotel_description'] ?></p>
    <p>Ville : <?= ($hotel['city_name']) ?></p>
    <p>Prix : <?= $hotel['hotel_price'] ?> €</p>
    <p>Disponibilité : <?= $hotel['hotel_availability'] ? 'Disponible' : 'Indisponible' ?></p>
<?php } else {?>
    <p>Détails non disponibles pour cet hôtel.</p>
<?php } ;?>
</div>

    <div class = "button"> <a href="room_check_controller.php?id=<?= $hotel['hotel_id'] ?>">Choisir cet hôtel</a> 
    </div>
<?php require_once __DIR__ . '/footer.php'; ?>
</body>
</html>