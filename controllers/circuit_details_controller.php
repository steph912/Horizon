<?php
session_start();
require_once __DIR__ . '/../models/circuit_model.php';

$offre = $_SESSION['offre_1'] ?? null;
$details = [
    'vols' => [],
    'hotels' => [],
    'activities' => []
];

if ($offre) {
    // Détails des vols
    foreach ($offre['vols'] as $vols) {
        foreach ((array)$vols as $vol) {
            if (!empty($vol['flight_id'])) {
                $vol['city_depart_name'] = getCityNameById($vol['city_depart_id']);
                $vol['city_arrive_name'] = getCityNameById($vol['city_arrive_id']);
                $vol['company_name'] = getFlightCompanyNameById($vol['flight_company_id']);
                $details['vols'][] = $vol;
            }
        }
    }
    // Détails des hôtels
foreach ($offre['hotels'] as $hotels) {
    foreach ((array)$hotels as $hotel) {
        if (!empty($hotel['hotel_id'])) {
            $hotel['city_name'] = getCityNameById($hotel['city_id']);
            $details['hotels'][] = $hotel;
        }
    }
}
    // Détails des activités
    foreach ($offre['activities'] as $activities) {
        foreach ((array)$activities as $activity) {
            if (!empty($activity['activity_id'])) {
                $activity['city_name'] = getCityNameById($activity['city_id']);
                $activity['theme_name'] = getThemeNameById($activity['theme_id']);
                $details['activities'][] = $activity;
            }
        }
    }
}

var_dump($details); // Pour déboguer, à supprimer en production

require_once __DIR__ . '/../views/circuit_details_view.php';