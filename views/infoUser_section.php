<?php
require_once __DIR__ . '/../models/hotel_model.php';

$checkin = $_SESSION['checkin_date'] ?? 'Not set';
$checkout = $_SESSION['checkout_date'] ?? 'Not set';
$guests = $_SESSION['guests'];

?>

<style>
.reservation-bar {
    background: #f2f2f2;
    padding: 10px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: sticky;
    top: 0;
    z-index: 1000;
    border-bottom: 1px solid #ccc;
    font-family: Arial, sans-serif;
}
.reservation-bar strong {
    margin-right: 8px;
}
.btn-edit {
    padding: 5px 10px;
    background: #007bff;
    color: #fff !important;
    text-decoration: none;
    border-radius: 4px;
    font-weight: bold;
}
.btn-edit:hover {
    background-color: #0056b3;
}
</style>

<div class="reservation-bar">
    <div>
        <strong>Check-in:</strong> <?= $checkin ?> &nbsp;&nbsp;
        <strong>Check-out:</strong> <?= $checkout ?> &nbsp;&nbsp;
        <strong>Voyageurs:</strong> <?= $guests ?>
    </div>
    <div>
        <a href="/horizon/controllers/hotel_find_controller.php" class="btn-edit">Modifier</a>
    </div>
</div>
