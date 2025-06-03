<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détail de l'offre</title>
    <link rel="stylesheet" href="../public/css/home.css">
  <link rel="stylesheet" href="../public/css/header.css">
  <link rel="stylesheet" href="../public/css/footer.css">
    <style>
        table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
        th, td { border: 1px solid #ccc; padding: 6px 10px; background:rgb(255, 255, 255); }
        th { background: #f0f0f0; }

        .detail-container{
        background-color: #DDA180;
        min-height: 55vh;
        }

        h1 {
        background-color: #DDA180;
        display: flex;
        justify-content: center;
        overflow: hidden;
        margin-top: 0px;
        }

        .form-btn-row .btn-retour {
        min-width: 180px;
        font-size: 1.1rem;
        border-radius: 18px;
        border: 2px solid #222;
        box-shadow: 0 2px 8px #0001;
        transition: background 0.2s, border 0.2s, color 0.2s;
        display: inline-block;
        height: 48px;
        line-height: 48px;
        vertical-align: middle;
        display:flex;
        justify-content:center;
        max-width: 200px;
        margin: 0 auto;  

    }

    .form-btn-row .btn-retour {
        background-color: #fff;
        color: #000;
        cursor: pointer;
        text-align: center;
        text-decoration: none;
    }
    </style>
</head>
<body>
<?php require_once __DIR__ . '/header.php'; ?>
<div class="detail-container">
    <h1>Détail de l'offre n°1</h1>

        <h3>Vols</h3>
        <?php if (!empty($details['vols'])): ?>
            <table>
                <tr>
                    <th>Départ</th><th>Arrivée</th><th>Date départ</th><th>Date arrivée</th><th>Compagnie</th><th>Prix</th><th>Disponibilité</th>
                </tr>
                <?php foreach ($details['vols'] as $vol): ?>
                    <tr>
                        <td><?= htmlspecialchars($vol['city_depart_name']) ?></td>
                        <td><?= htmlspecialchars($vol['city_arrive_name']) ?></td>
                        <td><?= htmlspecialchars($vol['flight_depart_time']) ?></td>
                        <td><?= htmlspecialchars($vol['flight_arrive_time']) ?></td>
                        <td><?= htmlspecialchars($vol['company_name']) ?></td>
                        <td><?= htmlspecialchars($vol['flight_price']) ?> €</td>
                        <td><?= $vol['flight_availability'] ? 'Disponible' : 'Indisponible' ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?><div>Aucun vol trouvé.</div><?php endif; ?>

        <h3>Hôtels</h3>
        <?php if (!empty($details['hotels'])): ?>
            <table>
                <tr>
                    <th>Nom</th><th>Ville</th><th>Type</th><th>Classement</th><th>Description</th><th>Prix</th><th>Disponibilité</th>
                </tr>
                <?php foreach ($details['hotels'] as $hotel): ?>
                    <tr>
                        <td><?= htmlspecialchars($hotel['hotel_name']) ?></td>
                        <td><?= htmlspecialchars($hotel['city_name']) ?></td>
                        <td><?= htmlspecialchars($hotel['hotel_type']) ?></td>
                        <td><?= htmlspecialchars($hotel['hotel_rating']) ?> <?php echo ("étoiles")?></td>
                        <td><?= htmlspecialchars($hotel['hotel_description']) ?></td>
                        <td><?= htmlspecialchars($hotel['hotel_price']) ?> €</td>
                        <td><?= $hotel['hotel_availability'] ? 'Disponible' : 'Indisponible' ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?><div>Aucun hôtel trouvé.</div><?php endif; ?>

        <h3>Activités</h3>
        <?php if (!empty($details['activities'])): ?>
            <table>
                <tr>
                    <th>Nom</th><th>Ville</th><th>Description</th><th>Thème</th><th>Prix</th><th>Disponibilité</th>
                </tr>
                <?php foreach ($details['activities'] as $activity): ?>
                    <tr>
                        <td><?= htmlspecialchars($activity['activity_name']) ?></td>
                        <td><?= htmlspecialchars($activity['city_name']) ?></td>
                        <td><?= htmlspecialchars($activity['description']) ?></td>
                        <td><?= htmlspecialchars($activity['theme_name']) ?></td>
                        <td><?= htmlspecialchars($activity['price']) ?> €</td>
                        <td><?= $activity['availability'] ? 'Disponible' : 'Indisponible' ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php else: ?><div>Aucune activité trouvée.</div><?php endif; ?>
    
    <div class ="form-btn-row">
    <a href="./circuit_controller.php?step=offers" class="btn-retour">Retour aux offres</a>
        </div>  
        </div>
<?php require_once __DIR__ . '/footer.php'; ?>

</body>
</html>