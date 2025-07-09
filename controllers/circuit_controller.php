<?php

session_start();

require_once __DIR__.'/../models/circuit_model.php';
$allActivities = getAllActivities();
if (!in_array('Aucune activité', $allActivities)) {
    $allActivities[] = 'Aucune activité';
}

// Traitement du formulaire de validation du circuit (étape résumé)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['validate_circuit'])) {
    // Mets à jour la session avec les nouvelles valeurs du formulaire
    $_SESSION['circuit_name'] = $_POST['circuit_name'];
    $_SESSION['circuit_participant'] = $_POST['circuit_participant'];
    $_SESSION['current_destination']['ville_depart'] = $_POST['ville_depart'];
    $_SESSION['current_destination']['date_depart'] = $_POST['date_depart'];
    $_SESSION['current_destination']['destination_principale'] = $_POST['destination_principale'];
    $_SESSION['current_destination']['ville_retour'] = $_POST['ville_retour'];
    $_SESSION['current_destination']['date_retour'] = $_POST['date_retour'];
    $_SESSION['current_destination']['destinations_intermediaires'] = $_POST['destinations_intermediaires'] ?? [];

    // Mets à jour les séjours, hôtels et activités
    foreach ($_SESSION['current_destination']['sejours'] as $i => &$sejour) {
        if (isset($_POST['hotels'][$i])) {
            $sejour['hotels'] = [$_POST['hotels'][$i]];
        }
        if (isset($_POST['activities'][$i])) {
            $sejour['activities'] = $_POST['activities'][$i];
        }
    }
    unset($sejour);

    // Redirige vers la page de recherche d'offres
    header('Location: ?step=offers');
    exit;
}

$cities = getAllCities();
$airports = getAllAirports();
$allHotelTypes = getAllHotelTypes();

// Regroupe les aéroports par city_id
$airports_by_city = [];
foreach ($airports as $airport) {
    $city_id = $airport['city_id'];
    if (!isset($airports_by_city[$city_id])) $airports_by_city[$city_id] = [];
    $airports_by_city[$city_id][] = $airport;
}


// Génération de l'offre à l'étape "offers"
if (isset($_GET['step']) && $_GET['step'] === 'offers') {
    $sejours = $_SESSION['current_destination']['sejours'];
    $current_destination = $_SESSION['current_destination'];
    // var_dump($current_destination);
    //  echo json_encode($current_destination['ville_depart']);
    //  echo json_encode($current_destination['destination_principale']);
    //  echo json_encode($current_destination['date_depart']);
        $offre['depart'] = [];
        $offre['sejour'] = [];
        
        $vol_depart = findFlight(
                $current_destination['ville_depart'],
                $current_destination['destination_principale'],
                $current_destination['date_depart']
        );

        $count = count($sejours);
        
        for ($j = 0; $j < $count -1; $j++){
            $ville_depart = $sejours[$j]["ville"]; 
            $ville_arrivee = $sejours[$j+1]["ville"];
            $date_depart = $sejours[$j+1]["date_arrivee"]; 
            $city_activity = $sejours[$j]["ville"];
            $theme = $sejours[$j]['activities'];
            $hotel = $sejours[$j]['hotels'][0];
            $hotel_type = $hotel['hebergement_type'];
            $guest = $hotel['nb_chambres'];
            $check_in = $hotel['date_arrivee'];         
            $check_out = $hotel['date_depart']; 

         
            $vols = findFlight($ville_depart,$ville_arrivee,$date_depart); 
            
            $activities = findActivities($city_activity,$theme);
            
            $hotels = findHotel($city_activity, $hotel_type, $guest, $check_in, $check_out);
            
            $offre['depart'] = $vol_depart;
            
            $offre['sejour'][] = [
            "ville" => $ville_depart,
            "vols" => $vols,
            "hotel" => $hotels,
            "activities" => $activities           
            ];

            // echo json_encode($offre);
        };

        



    // echo json_encode($offre);

    
    };




    // Conversion des noms de ville en city_id
    // $ville_depart_id = getCityIdByName($_SESSION['current_destination']['ville_depart'], $cities) ?? [];
    // $ville_arrivee_id = getCityIdByName($_SESSION['current_destination']['destination_principale'], $cities) ?? [];
    // $ville_retour_id = getCityIdByName($_SESSION['current_destination']['ville_retour'], $cities) ?? [];

    // // Vols principaux

    // $offre['vols'][] = findFlight($ville_depart_id, $ville_arrivee_id, $_SESSION['current_destination']['date_depart']) ?? [];

    // // Vols intermédiaires et retour
    // if (isset($sejours[1])) {
    //     $ville2_id = getCityIdByName($sejours[1]['ville'], $cities);
    //     $offre['vols'][] = findFlight($ville_arrivee_id, $ville2_id, $sejours[1]['date_arrivee']);
    //     $offre['vols'][] = findFlight($ville2_id, $ville_depart_id, $_SESSION['current_destination']['date_retour']);
    // }

    // // Hôtels et activités pour chaque séjour (hors ville de retour)
    // foreach ($sejours as $i => $sejour) {
    //     if ($i == count($sejours) - 1) continue; // ignore la ville de retour
    //     $city_id = getCityIdByName($sejour['ville'], $cities);

    //     // Hôtel
    //     $hotel = $sejour['hotels'][0] ?? null;
    //     if ($hotel && empty($hotel['aucun'])) {
    //         $offre['hotels'][] = findHotel($city_id, $hotel['hebergement_type'], $hotel['etoiles']);
    //     }

    //     // Activités
    //     if (!empty($sejour['activities'])) {
    //         foreach ($sejour['activities'] as $theme_name) {
    //             if ($theme_name !== "Aucune activité") {
    //                 $theme_id = getThemeIdByName($theme_name);
    //                 if ($theme_id) {
    //                     $offre['activities'][] = findActivities($city_id, $theme_id);
    //                 }
    //             }
    //         }
    //     }
    // }

    // $_SESSION['offre_1'] = $offre;

    // require_once __DIR__."/../views/circuit_view.php";
    // exit;


require_once __DIR__."/../views/circuit_view.php";
