<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $userId = $_POST['user_id'] ?? '';
    $total = $_POST['total'] ?? '';
    $status = $_POST['order_status'] ?? 0;

    if ($status == 1) {
        echo "<h1>Merci pour votre achat !</h1>";
        echo "<p>Votre commande a été confirmée.</p>";
        echo "<p>Total payé : $total €</p>";
    } else {
        echo "<h1>Erreur de paiement.</h1>";
    }
    ?>
    <a href="/horizon/controllers/user_connection_controller.php" class="return-btn">Return</a>
    
</body>
</html>