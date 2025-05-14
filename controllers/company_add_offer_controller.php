<?php 
require_once '../models/connection_db_model.php';
require_once '../models/company_add_offer_model.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? null;

    try {
        switch ($type) {

            case 'flight':
                $depart = $_POST['flight_depart_time'];
                $arrive = $_POST['flight_arrive_time'];

                if ($arrive < $depart) {
                    header("Location: ../views/company_add_offer_view.php?error=flight_time");
                    exit;
                }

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
                $start = $_POST['activity_start_time'];
                $end = $_POST['activity_end_time'];

                if ($end < $start) {
                    header("Location: ../views/company_add_offer_view.php?error=activity_time");
                    exit;
                }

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
