<?php
session_start();
require_once __DIR__ . '/../models/dev.php'; // connection to PDO

if (!isset($_SESSION['company_id'])) {
    header("Location: connection_company.php?error=1");
    exit;
}

$companyId = $_SESSION['company_id'];

// Fetch reservations for this company
$stmt = $pdo->prepare("SELECT * FROM reservations WHERE company_id = ?");
$stmt->execute([$companyId]);
$reservations = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Page Entreprise - Réservations</title>
</head>
<body>

<h1>Bienvenue, <?php echo htmlspecialchars($_SESSION['company_name']); ?> !</h1>

<h2>Vos réservations :</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Date</th>
        <th>Heure</th>
        <th>Status</th>
        <th>Créé le</th>
    </tr>
    <?php foreach ($reservations as $reservation): ?>
    <tr>
        <td><?php echo htmlspecialchars($reservation['id']); ?></td>
        <td><?php echo htmlspecialchars($reservation['reservation_date']); ?></td>
        <td><?php echo htmlspecialchars($reservation['reservation_time']); ?></td>
        <td><?php echo htmlspecialchars($reservation['status']); ?></td>
        <td><?php echo htmlspecialchars($reservation['created_at']); ?></td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>

