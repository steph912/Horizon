<?php
session_start();
require_once __DIR__ . '/../models/booking_model.php';

//condition if got token alors change order status

$userId = $_GET['user_id'];
$status = $_GET['order_status'];
$total = getTotalBookingAmountByUser($userId);
$StatusChange = ChangeOrderStatus($userId);

if ($status == 1) {
    clearPanierByUser($userId);
}

//header("Location: http://horizon/controllers/bookingconfirm_controller?user_id={$userId}&order_status=1");
exit;

// http://localhost/horizon/controllers/bookingconfirm_controller.php?user_id=1&order_status=1