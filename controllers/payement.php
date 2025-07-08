<?php
require_once '../controllers/businesshadsahke_v2.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && !empty($_GET)) {
    launch_business_transaction($_GET); 
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Paiement</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../public/css/payement.css">
</head>
<body>

  <form action="" method="get" class="form">

    <!-- Images qui vont entrer dans le panier -->
    <div class="icon-group">
      <img src="../public/images/hotel_icon.png" class="icon" alt="hôtel">
      <img src="../public/images/flight_icon.png" class="icon" alt="avion">
      <img src="../public/images/activity_icon.png" class="icon" alt="activité">
    </div>

    <!-- Image du panier -->
    <div id="cart">
      <img src="../public/images/cart.png" alt="Panier">
    </div>

    <p>Montant de la commande : <?= htmlspecialchars($_POST['order_amount']) ?> €</p>
    <input type="hidden" name="order_amount" value="<?= htmlspecialchars($_POST['order_amount'] ?? '') ?>">
    <input type="hidden" name="order_id" value="<?= htmlspecialchars($_POST['order_id'] ?? '') ?>">

    <button type="submit">Valider le paiement</button>

  </form>
  <script src="../public/js/payement.js"></script>
</body>
</html>
