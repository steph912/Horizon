<?php
require_once '../models/connection_db_model.php';
require_once '../models/company_add_offer_model.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? null;

    try {
        switch ($type) {
            case 'flight':
                insertFlight($db, $_POST);
                break;
            case 'hotel':
                insertHotel($db, $_POST);
                break;
            case 'activity':
                insertActivity($db, $_POST);
                break;
            default:
                throw new Exception("Type d’offre non reconnu.");
        }

        header("Location: ../views/company_add_offer_view.php?success=1");
    } catch (Exception $e) {
        header("Location: ../views/company_add_offer_view.php?error=" . urlencode($e->getMessage()));
    }
    exit;
}
