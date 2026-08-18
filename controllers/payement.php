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
  <link rel="stylesheet" href="/horizon/public/css/payement.css">
</head>
<body>

  <form action="" method="get" class="form">

    <!-- Image du panier -->
    <div id="cart">
      <img src="/horizon/public/images/avion_icon.png" alt="Panier">
    </div>

    <div class="cart-line"></div>
    <a href="/horizon/controllers/booking_controller.php" class="btn-close" title="Retour">×</a>


    <p>Montant de la commande : <?= htmlspecialchars($_POST['order_amount']) ?> €</p>
    <input type="hidden" name="order_amount" value="<?= htmlspecialchars($_POST['order_amount'] ?? '') ?>">
    <input type="hidden" name="order_id" value="<?= htmlspecialchars($_POST['order_id'] ?? '') ?>">

    <button type="submit">Valider le paiement</button>

  </form>
  <script src="/horizon/public/js/payement.js"></script>
</body>
</html>
