<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php if ($hotel) { ?>
    <h2><?= $hotel['hotel_name'] ?></h2>
    <p>Description : <?= $hotel['hotel_description'] ?></p>
    <p>Ville : <?= ($hotel['city_name']) ?></p>
    <p>Capacité : <?= $hotel['hotel_capacity'] ?> personnes</p>
    <p>Prix : <?= $hotel['hotel_price'] ?> €</p>
    <p>Disponibilité : <?= $hotel['hotel_availability'] ? 'Disponible' : 'Indisponible' ?></p>
<?php } else {?>
    <p>Détails non disponibles pour cet hôtel.</p>
<?php } ;?>

</body>
</html>