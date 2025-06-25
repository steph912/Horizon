<?php
session_start();
require_once __DIR__ . '/../models/booking_model.php';
require_once __DIR__ . '/../models/connection_db.php';

$userId = $_GET['user_id'] ?? null;
$status = $_GET['order_status'] ?? null;
$token = $_GET['token'] ?? null;
upsertOrderSummary($userId);

if ($userId === null || $token === null) {
    die("Missing user_id or token.");
}

if (!isValidToken($userId, $token)) {
    die("Invalid token.");
}

$total = getTotalBookingAmountByUser($userId);

if ((int)$status === 1) {
    ChangeOrderStatus($userId);
    clearPanierByUser($userId);
}

exit;

//header("Location: http://horizon/controllers/bookingconfirm_controller?user_id={$userId}&order_status=1");
// http://horizon.exp.esiea.fr/horizon/controllers/bookingconfirm_controller.php?user_id=1&order_status=1