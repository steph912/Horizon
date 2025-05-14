<?php
session_start();

// Création du tableau circuit
if (!isset($_SESSION['circuit'])) {
    $_SESSION['circuit'] = [];
}

// Détermine l'étape de base (name)
$step = isset($_GET['step']) ? $_GET['step'] : 'name';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Step 1 : Récupère et sauvegarde le nom du circuit
    if ($step === 'name') {
        $_SESSION['circuit_name'] = $_POST['circuit_name'];
        $_SESSION['circuit_participant'] = $_POST['circuit_participant'];
        header('Location: ?step=city'); exit;
    }
    // Step 2 : Récupère et sauvegarde la ville choisie
    if ($step === 'city') {
        $_SESSION['current_destination'] = [
            'city_departure' => $_POST['city_departure'],
            'current_destination' => $_POST['current_destination'],
            'city_back' => $_POST['city_back']
        ];
        header('Location: ?step=date'); exit;
    }
    // Step 3 : Récupère et sauvegarde les dates de séjour
    if ($step === 'date') {
        $_SESSION['current_destination']['start_date'] = $_POST['start_date'];
        $_SESSION['current_destination']['end_date'] = $_POST['end_date'];
        header('Location: ?step=hotel'); exit;
    }
    // Step 4 : Récupère et sauvegarde le type d'hébergement et le nombre d'étoiles
    if ($step === 'hotel') {
        // On récupère les infos de l'hôtel courant
        $hotel = [
            'hebergement_type' => $_POST['hebergement_type'],
            'etoiles' => $_POST['etoiles'],
            'nb_chambres' => $_POST['nb_chambres'],
            'hotel_start_date' => $_POST['hotel_start_date'],
            'hotel_end_date' => $_POST['hotel_end_date'],
        ];

        // On stocke les hôtels dans un tableau (un séjour peut avoir plusieurs hôtels)
        if (!isset($_SESSION['current_destination']['hotels'])) {
            $_SESSION['current_destination']['hotels'] = [];
        }
        $_SESSION['current_destination']['hotels'][] = $hotel;

        // Vérifie s'il reste des jours après le dernier hôtel
        $hotel_end = new DateTime($_POST['hotel_end_date']);
        $destination_end = new DateTime($_SESSION['current_destination']['end_date']);

        if ($hotel_end < $destination_end) {
            // Il reste des jours, proposer un nouvel hôtel pour la période suivante
            // On mémorise la prochaine date de début d'hôtel
            $_SESSION['current_destination']['next_hotel_start'] = $hotel_end->modify('+1 day')->format('Y-m-d');
            header('Location: ?step=hotel'); exit;
        } else {
            // Plus de jours à couvrir, passer à l'étape suivante
            unset($_SESSION['current_destination']['next_hotel_start']);
            header('Location: ?step=activity'); exit;
        }
    }
    // Step 5 : Récupère et sauvegarde les activités sélectionnées
    if ($step === 'activity') {
        $_SESSION['current_destination']['activities'] = $_POST['activities'];
        header('Location: ?step=add_destination'); exit;
    }
    // Step 6 : Ajoute la destination au circuit et demande si on ajoute une autre destination
    if ($step === 'add_destination') {
        $_SESSION['circuit'][] = $_SESSION['current_destination'];
        unset($_SESSION['current_destination']);
        
        // Redirige vers l'ajout d'une nouvelle destination ou le résumé du circuit
        if ($_POST['add_another'] === 'yes') {
            header('Location: ?step=city'); exit;
        } else {
            header('Location: ?step=summary'); exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Circuit</title>
</head>

<style>

.progress-bar {
    display: flex;
    margin-bottom: 20px;
}

.progress-step {
    flex: 1;
    height: 10px;
    border: 1px solid #000;
    border-radius: 5px;
    background-color: white;
}

.progress-step.active,
.progress-step.completed {
    background-color: #28a745;
}
</style>

<script>
// La end_date ne peut pas être inférieur à la start_date
document.addEventListener("DOMContentLoaded", function() {
    const startDate = document.getElementById("start_date");
    const endDate = document.getElementById("end_date");

    startDate.addEventListener("change", function() {
        endDate.min = this.value;
        if (endDate.value < this.value) {
            endDate.value = this.value;
        }
    });
});
</script>

<body>

<?php
// Liste des étapes pour la barre de progression
$steps = ['name', 'city', 'date', 'hotel', 'activity','add_destination','summary'];
$currentIndex = array_search($step, $steps);
?>

<!-- Affiche la barre de progression -->
<div class="progress-bar">
    <?php foreach ($steps as $index => $s): ?>
        <div class="progress-step <?php
            if ($index < $currentIndex) echo 'completed';
            elseif ($index == $currentIndex) echo 'active';
        ?>"></div>
    <?php endforeach; ?>
</div>

<!-- Formulaire du nom du circuit -->
<?php if ($step === 'name'): ?>
<h2>Étape 1 : Donnez un nom à votre circuit</h2>
<form method="post">
    <input type="text" name="circuit_name" placeholder="Entrez un nom pour votre circuit" required>
    <input type="number" name="circuit_participant" placeholder="Entrez le nombre de participant" required>
    <button type="submit">Suivant</button>
</form>

<!-- Formulaire des villes -->
<?php elseif ($step === 'city'): ?>
<h2>Étape 2 : Choisissez une ville</h2>
<form method="post">
    <input type="text" name="city_departure" placeholder="Entrez une ville de départ" required>
    <input type="text" name="current_destination" placeholder="Entrez une destination" required>
    <input type="text" name="city_back" placeholder="Entrez une ville de retour" required>
    <button type="submit">Suivant</button>
</form>

<!-- Formulaire des dates -->
<?php elseif ($step === 'date'): ?>
<h2>Étape 3 : Choisissez les dates</h2>
<form method="post">
<?php
$today = date('Y-m-d');
?>
Du <input type="date" name="start_date" id="start_date" min="<?= $today ?>" required>
au <input type="date" name="end_date" id="end_date" min="<?= $today ?>" required>
    <button type="submit">Suivant</button>
</form>

<!-- Formulaire de l'hôtel -->
<?php elseif ($step === 'hotel'): ?>
<h2>Étape 4 : Choisissez le type d'hôtel</h2>
<form method="post">
    <select name="hebergement_type" required>
        <option value="Auberge">Auberge</option>
        <option value="Auberge de jeunesse">Auberge de jeunesse</option>
        <option value="Hotel">Hotel</option>
        <option value="Appartement">Appartement</option>
        <option value="Maison">Maison</option>
    </select>

    <select name="etoiles" required>
        <option value="1">Aucune étoile</option>
        <option value="2">1 étoile</option>
        <option value="3">2 étoiles</option>
        <option value="4">3 étoiles</option>
        <option value="5">4 étoiles</option>
        <option value="6">5 étoiles</option>
    </select>

    <!-- Nombre de chambres -->
    <input type="number" name="nb_chambres" min="1" placeholder="Nombre de chambres" required>

    <!-- Dates de séjour à l'hôtel -->
    <?php
    $start = isset($_SESSION['current_destination']['next_hotel_start']) ? $_SESSION['current_destination']['next_hotel_start'] : $_SESSION['current_destination']['start_date'];
    $end = $_SESSION['current_destination']['end_date'];
    ?>
    Séjour à l'hôtel du 
    <input type="date" name="hotel_start_date" id="hotel_start_date" min="<?= $start ?>" max="<?= $end ?>" required>
    au 
    <input type="date" name="hotel_end_date" id="hotel_end_date" min="<?= $start ?>" max="<?= $end ?>" required>

    <button type="submit">Suivant</button>
</form>

<script>
// Empêche de choisir des dates d'hôtel hors du séjour
document.addEventListener("DOMContentLoaded", function() {
    const hotelStart = document.getElementById("hotel_start_date");
    const hotelEnd = document.getElementById("hotel_end_date");

    hotelStart.addEventListener("change", function() {
        hotelEnd.min = this.value;
        if (hotelEnd.value < this.value) {
            hotelEnd.value = this.value;
        }
    });
});
</script>

<!-- Formulaire des activités -->
<?php elseif ($step === 'activity'): ?>
<h2>Étape 5 : Choisissez le thème de vos activités</h2>
<form method="post">
    <label> <input type="checkbox" name="activities[]" value="Culture"> Culture</label><br>
    <label> <input type="checkbox" name="activities[]" value="Aventure"> Aventure</label><br>
    <label> <input type="checkbox" name="activities[]" value="Gastronomie"> Gastronomie</label><br>
    <label> <input type="checkbox" name="activities[]" value="Nature"> Nature</label><br>
    <label> <input type="checkbox" name="activities[]" value="Détente"> Détente</label><br>
    <label> <input type="checkbox" name="activities[]" value="Sport"> Sport</label><br>
    <button type="submit">Suivant</button>
</form>

<!-- Formulaire pour ajouter une nouvelle destination ou pas -->
<?php elseif ($step === 'add_destination'): ?>
<h2>Voulez-vous ajouter une nouvelle destination à votre circuit ?</h2>
<form method="post">
    <button name="add_another" value="yes">Oui</button>
    <button name="add_another" value="no">Non</button>
</form>

<!-- Affiche le résumé du circuit (Affichera les offres) -->
<?php elseif ($step === 'summary'): ?>
<h2>Votre circuit</h2>
<p><strong>Nom du circuit :</strong> <?php echo ($_SESSION['circuit_name']); ?> (pour <?php echo ($_SESSION['circuit_participant'])?> personnes)</p>
<ul>
<?php foreach ($_SESSION['circuit'] as $destination): ?>
    <?php
    $startDate = new DateTime($destination['start_date']);
    $endDate = new DateTime($destination['end_date']);
    $interval = $startDate->diff($endDate);
    $days = $interval->days;
    ?>
    <li>
        <strong>Ville de départ :</strong> <?php echo ($destination['city_departure']); ?><br>
        <strong>Destination :</strong> <?php echo ($destination['current_destination']); ?><br>
        <strong>Ville de retour :</strong> <?php echo ($destination['city_back']); ?><br>
        Dates : <?php echo ($destination['start_date']); ?> - <?php echo ($destination['end_date']); ?> (<?php echo $days; ?> jour<?php echo $days > 1 ? 's' : ''; ?>)<br>
        Hôtels :
        <ul>
            <?php foreach ($destination['hotels'] as $hotel): ?>
                <li>
                    Type : <?php echo ($hotel['hebergement_type']); ?> (<?php echo ($hotel['etoiles']); ?> étoiles)<br>
                    Nombre de chambres : <?php echo ($hotel['nb_chambres']); ?><br>
                    Séjour : <?php echo ($hotel['hotel_start_date']); ?> - <?php echo ($hotel['hotel_end_date']); ?>
                </li>
            <?php endforeach; ?>
        </ul>
        Activités:
        <ul>
            <?php if (!empty($destination['activities'])): ?>
                <?php foreach ($destination['activities'] as $activity): ?>
                    <li><?php echo ($activity); ?></li>
                <?php endforeach; ?>
            <?php else: ?>
                <li>Aucune activité</li>
            <?php endif; ?>
        </ul>
    </li>
<?php endforeach; ?>
</ul>

<!-- Lien pour créer un nouveau circuit -->
<a href="?step=name">Créer un nouveau circuit</a>

<!-- Destruction de la session -->
<?php session_destroy(); ?>

<!-- Ajout du formulaire de recherche des offres -->
<?php
require_once __DIR__."/../controllers/circuit_controller.php";

$db = new PDO('mysql:host=localhost;dbname=voyage;charset=utf8mb4', 'root', '');
$controller = new CircuitController($db);
$offers = $controller->handleFilterRequest();
?>

<!-- Formulaire des filtres -->
<h2>Résultats des offres</h2>

<!-- Affichage des offres -->
<?php if (!empty($offers)): ?>
    <h2>Résultats des offres</h2>
    <ul>
        <?php foreach ($offers as $offer): ?>
            <li>
                <strong>Vol :</strong> Départ le <?php echo $offer['flight_depart_time']; ?>, Arrivée le <?php echo $offer['flight_arrive_time']; ?><br>
                <strong>Destination :</strong> <?php echo $offer['destination_city']; ?><br>
                <strong>Hôtel :</strong> <?php echo $offer['hotel_name']; ?> (<?php echo $offer['hotel_category']; ?> étoiles)<br>
                <strong>Activité :</strong> <?php echo $offer['activity_name']; ?> (Thème : <?php echo $offer['theme_name']; ?>)
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p>Aucune offre trouvée pour vos critères.</p>
<?php endif; ?>
<?php endif; ?>

</body>
</html>