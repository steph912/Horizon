<?php
session_start();
require_once '../models/company_add_offer_model.php';

$last_hotel_id = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['type']) && $_POST['type'] === 'hotel') {
        // Ajout hôtel
        $last_hotel_id = insertHotel($db, $_POST);
        $_SESSION['popup_message'] = "Hôtel ajouté. Ajoutez maintenant les chambres.";
        $_SESSION['popup_type'] = "success";
    } elseif (isset($_POST['type']) && $_POST['type'] === 'room') {
        // Ajout chambre
        insertRoom($db, $_POST);
        $_SESSION['popup_message'] = "Chambre ajoutée à l'hôtel.";
        $_SESSION['popup_type'] = "success";
        $last_hotel_id = $_POST['hotel_id'];
    } elseif (isset($_POST['type']) && $_POST['type'] === 'hotel_with_rooms') {
        // Ajout hôtel
        $last_hotel_id = insertHotel($db, $_POST);
        // Ajout des chambres
        if (!empty($_POST['rooms']) && is_array($_POST['rooms'])) {
            foreach ($_POST['rooms'] as $room) {
                $room['hotel_id'] = $last_hotel_id;
                insertRoom($db, $room);
            }
        }
        $_SESSION['popup_message'] = "Hôtel et chambres ajoutés avec succès.";
        $_SESSION['popup_type'] = "success";
    } elseif (isset($_POST['type']) && $_POST['type'] === 'flight') {
        insertFlight($db, $_POST);
        $_SESSION['popup_message'] = "Vol ajouté avec succès.";
        $_SESSION['popup_type'] = "success";
    } elseif (isset($_POST['type']) && $_POST['type'] === 'activity') {
        try {
            $activity_id = insertActivity($db, $_POST);

            // Thèmes multiples
            if (!empty($_POST['themes']) && is_array($_POST['themes'])) {
                foreach ($_POST['themes'] as $theme_id) {
                    insertActivityTheme($db, $activity_id, $theme_id);
                }
            }

            // Image principale
            if (isset($_FILES['activity_image']) && $_FILES['activity_image']['error'] === UPLOAD_ERR_OK) {
                $img_name = uniqid('activity_') . '_' . basename($_FILES['activity_image']['name']);
                $img_path = '/horizon/public/images/activités/' . $img_name;
                move_uploaded_file($_FILES['activity_image']['tmp_name'], $_SERVER['DOCUMENT_ROOT'] . $img_path);
                insertActivityImage($db, $activity_id, $img_path, true);
            }

            // Créneaux horaires
            if (!empty($_POST['timeslots']) && is_array($_POST['timeslots'])) {
                foreach ($_POST['timeslots'] as $slot) {
                    insertTimeslot($db, $activity_id, $slot);
                }
            }

            $_SESSION['popup_message'] = "Activité ajoutée avec succès.";
            $_SESSION['popup_type'] = "success";
        } catch (Exception $e) {
            $_SESSION['popup_message'] = "Erreur lors de l'ajout de l'activité : " . $e->getMessage();
            $_SESSION['popup_type'] = "error";
        }
        header('Location: ../controllers/company_add_offer_controller.php');
        exit;
    }
}

$popupMessage = $_SESSION['popup_message'] ?? '';
$popupType = $_SESSION['popup_type'] ?? '';
unset($_SESSION['popup_message'], $_SESSION['popup_type']);

if (isset($_GET['error']) && isset($_GET['from']) && $_GET['from'] === 'controller') {
    $popupType = "error";
    switch ($_GET['error']) {
        case 'flight':
            $popupMessage = "Cette offre de vol existe déjà.";
            break;
        case 'flight_time':
            $popupMessage = "La date d'arrivée ne peut pas être avant la date de départ.";
            break;
        case 'hotel':
            $popupMessage = "Cette offre d’hôtel existe déjà.";
            break;
        case 'activity':
            $popupMessage = "Cette offre d’activité existe déjà.";
            break;
        case 'activity_time':
            $popupMessage = "La date de fin de l’activité ne peut pas être avant la date de début.";
            break;
    }
}

$last_hotel_name = '';
if (!empty($last_hotel_id)) {
    $last_hotel_name = getHotelNameById($db, $last_hotel_id);
}

$hotel_cities = getAllCities($db);
$flight_cities = getAllCities($db);
$flight_companies = getAllFlightCompanies($db);
$airports = getAllAirports($db);

$airports_by_city = [];
foreach ($airports as $airport) {
    $airports_by_city[$airport['city_id']][] = [
        'airport_id' => $airport['airport_id'],
        'airport_name' => $airport['airport_name']
    ];
}

// Charger les données pour le formulaire
$themes = getAllThemes($db);
$activity_cities = getAllCities($db);

require_once __DIR__."/../views/company_add_offer_view.php";