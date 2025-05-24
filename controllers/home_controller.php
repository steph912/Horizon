<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: user_connection_controller.php');
    exit;
}

require_once __DIR__.'/../views/home_view.php';
