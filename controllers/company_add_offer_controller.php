<?php
session_start();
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
                    $_SESSION['popup_message'] = "La date d'arrivée ne peut pas être avant la date de départ.";
                    $_SESSION['popup_type'] = "error";
                    header("Location: ../views/company_add_offer_view.php");
                    exit;
                }

                if (flightOfferExists($db, $_POST)) {
                    $_SESSION['popup_message'] = "Cette offre de vol existe déjà.";
                    $_SESSION['popup_type'] = "error";
                    header("Location: ../views/company_add_offer_view.php");
                    exit;
                }

                insertFlight($db, $_POST);
                break;

            case 'hotel':
                if (hotelOfferExists($db, $_POST)) {
                    $_SESSION['popup_message'] = "Cette offre d’hôtel existe déjà.";
                    $_SESSION['popup_type'] = "error";
                    header("Location: ../views/company_add_offer_view.php");
                    exit;
                }
                insertHotel($db, $_POST);
                break;

            case 'activity':
                $start = $_POST['activity_start_time'];
                $end = $_POST['activity_end_time'];

                if ($end < $start) {
                    $_SESSION['popup_message'] = "La date de fin de l’activité ne peut pas être avant la date de début.";
                    $_SESSION['popup_type'] = "error";
                    header("Location: ../views/company_add_offer_view.php");
                    exit;
                }

                if (activityOfferExists($db, $_POST)) {
                    $_SESSION['popup_message'] = "Cette offre d’activité existe déjà.";
                    $_SESSION['popup_type'] = "error";
                    header("Location: ../views/company_add_offer_view.php");
                    exit;
                }

                insertActivity($db, $_POST);
                break;

            default:
                throw new Exception("Type d’offre non reconnu.");
        }

        $_SESSION['popup_message'] = "Offre ajoutée avec succès !";
        $_SESSION['popup_type'] = "success";
        header("Location: ../views/company_add_offer_view.php");
        exit;

    } catch (Exception $e) {
        echo 'Erreur : ' . $e->getMessage();
        exit;
    }
}
