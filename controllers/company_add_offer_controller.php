<?php 
require_once '../models/connection_db_model.php';
require_once '../models/company_add_offer_model.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? null;

    try {
        switch ($type) {
            case 'flight':
                if (flightOfferExists($db, $_POST)) {
                    header("Location: ../views/company_add_offer_view.php?error=flight");
                    exit;
                }
                insertFlight($db, $_POST);
                break;

            case 'hotel':
                if (hotelOfferExists($db, $_POST)) {
                    header("Location: ../views/company_add_offer_view.php?error=hotel");
                    exit;
                }
                insertHotel($db, $_POST);
                break;

            case 'activity':
                if (activityOfferExists($db, $_POST)) {
                    header("Location: ../views/company_add_offer_view.php?error=activity");
                    exit;
                }
                insertActivity($db, $_POST);
                break;

            default:
                throw new Exception("Type d’offre non reconnu.");
        }

        header("Location: ../views/company_add_offer_view.php?success=1");
        exit;

    } catch (Exception $e) {
        echo 'Erreur : ' . $e->getMessage();
        exit;
    }    
}
