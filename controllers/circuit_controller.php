<?php
session_start();
require_once __DIR__.'/../models/circuit_model.php';

$pdo = new PDO('mysql:host=localhost;dbname=voyage;charset=utf8mb4', 'root', '');

$step = $_GET['step'] ?? $_POST['step'] ?? 'name';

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

require_once __DIR__."/../views/circuit_view.php";