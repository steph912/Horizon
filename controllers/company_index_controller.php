<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: company_user_connection_controller.php');
    exit;
}

require_once __DIR__.'/../views/company_index_view.php';


