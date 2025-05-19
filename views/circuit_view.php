<?php
session_start();

// Création du tableau circuit
if (!isset($_SESSION['circuit'])) {
    $_SESSION['circuit'] = [];
}

// Détermine l'étape de base 
$step = isset($_GET['step']) ? $_GET['step'] : 'name';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Step 1 : Récupère et sauvegarde le nom du circuit
    if ($step === 'name') {
        $_SESSION['circuit_name'] = $_POST['circuit_name'];
        $_SESSION['circuit_participant'] = $_POST['circuit_participant'];
        header('Location: ?step=city'); exit;
    }
    // Step 2 : Ville et dates
    if ($step === 'city') {
        $destinations_intermediaires = $_POST['destinations_intermediaires'] ?? [];
        if (isset($_POST['add_intermediaire'])) {
            $destinations_intermediaires[] = ['ville' => '', 'date' => ''];
        }
        if (isset($_POST['remove_intermediaire'])) {
            $remove = intval($_POST['remove_intermediaire']);
            unset($destinations_intermediaires[$remove]);
            $destinations_intermediaires = array_values($destinations_intermediaires);
        }
        // Vérification stricte avant validation
        if (!isset($_POST['add_intermediaire']) && !isset($_POST['remove_intermediaire'])) {
            $date_depart = $_POST['date_depart'];
            $date_retour = $_POST['date_retour'];
            if (empty($date_depart) || empty($date_retour) || $date_retour <= $date_depart) {
                $error = "La date de retour doit être strictement après la date de départ.";
            } else {
                // Triage des destinations intermédiaire par leur date
                usort($destinations_intermediaires, function($a, $b) {
                    return strtotime($a['date']) <=> strtotime($b['date']);
                });

                $_SESSION['current_destination'] = [
                    'ville_depart' => $_POST['ville_depart'],
                    'destination_principale' => $_POST['destination_principale'],
                    'ville_retour' => $_POST['ville_retour'],
                    'date_depart' => $date_depart,
                    'date_retour' => $date_retour,
                    'destinations_intermediaires' => $destinations_intermediaires
                ];

                $sejours = [];

                // Destination principale
                $sejours[] = [
                    'ville' => $_POST['destination_principale'],
                    'date_arrivee' => $_POST['date_depart'],
                    'date_depart' => $destinations_intermediaires[0]['date'] ?? $_POST['date_retour'],
                    'hotels' => []
                ];

                // Destinations intermédiaires
                for ($i = 0; $i < count($destinations_intermediaires); $i++) {
                    $sejours[] = [
                        'ville' => $destinations_intermediaires[$i]['ville'],
                        'date_arrivee' => $destinations_intermediaires[$i]['date'],
                        'date_depart' => $destinations_intermediaires[$i+1]['date'] ?? $_POST['date_retour'],
                        'hotels' => []
                    ];
                }

                // Ville de retour
                $sejours[] = [
                    'ville' => $_POST['ville_retour'],
                    'date_arrivee' => $_POST['date_retour'],
                    'date_depart' => $_POST['date_retour'],
                    'hotels' => []
                ];

                $_SESSION['current_destination']['sejours'] = $sejours;
                header('Location: ?step=hotel'); exit;
            }
        }
        // Sinon, on réaffiche le formulaire avec les champs mis à jour
        $_POST['destinations_intermediaires'] = $destinations_intermediaires;
    }
    
    // Step 3 : Récupère et sauvegarde le type d'hébergement et le nombre d'étoiles
    if ($step === 'hotel') {
        foreach ($_POST['hotels'] as $index => $hotel) {
            $_SESSION['current_destination']['sejours'][$index]['hotels'][] = $hotel;
        }
        header('Location: ?step=activity'); exit;
    }
    // Step 4 : Récupère et sauvegarde les activités sélectionnées
    if ($step === 'activity') {
        foreach ($_POST['activities'] as $index => $activities) {
            $_SESSION['current_destination']['sejours'][$index]['activities'] = $activities;
        }
        header('Location: ?step=summary'); exit;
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

// La date de retour doit être au moins le lendemain de la date de départ
document.addEventListener("DOMContentLoaded", function() {
    const startDate = document.getElementById("date_depart");
    const endDate = document.getElementById("date_retour");
    function updateMinRetour() {
        if (startDate.value) {
            let minRetour = new Date(startDate.value);
            minRetour.setDate(minRetour.getDate() + 1);
            endDate.min = minRetour.toISOString().split('T')[0];
            if (endDate.value < endDate.min) {
                endDate.value = endDate.min;
            }
        } else {
            endDate.min = startDate.min;
        }
    }
    startDate.addEventListener("change", updateMinRetour);
    updateMinRetour();
});

// Appuies sur : aucun hotel = désactive le choix pour cette destination
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('input[type=checkbox][name^="hotels"]').forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            const fieldset = this.closest('fieldset');
            const selects = fieldset.querySelectorAll('select');
            const number = fieldset.querySelector('input[type=number]');
            if (this.checked) {
                selects.forEach(s => { s.disabled = true; s.required = false; });
                if (number) { number.disabled = true; number.required = false; }
            } else {
                selects.forEach(s => { s.disabled = false; s.required = true; });
                if (number) { number.disabled = false; number.required = true; }
            }
        });
        checkbox.dispatchEvent(new Event('change'));
    });
});
</script>

<body>

<?php
// Liste des étapes pour la barre de progression
$steps = ['name', 'city', 'hotel', 'activity','summary'];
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

<!-- Formulaire des villes + dates -->
<?php elseif ($step === 'city'): ?>
<h2>Étape 2 : Destinations et dates</h2>
<?php if (!empty($error)): ?>
    <div style="color:red"><?= ($error) ?></div>
<?php endif; ?>
<form method="post">
    <?php
    $today = date('Y-m-d');
    $date_depart = $_POST['date_depart'] ?? '';
    $date_retour = $_POST['date_retour'] ?? '';
    $destinations_intermediaires = $_POST['destinations_intermediaires'] ?? [];
    $used_dates = [];
    ?>
    <label>Ville de départ : <input type="text" name="ville_depart" required value="<?= ($_POST['ville_depart'] ?? '') ?>"></label><br>
    <label>Date de départ : <input type="date" name="date_depart" min="<?= $today ?>" required value="<?= ($date_depart) ?>"></label><br>
    <label>Première destination : <input type="text" name="destination_principale" required value="<?= ($_POST['destination_principale'] ?? '') ?>"></label><br>
    <label>Ville de retour : <input type="text" name="ville_retour" required value="<?= ($_POST['ville_retour'] ?? '') ?>"></label><br>
    <?php
    // Calcule le min pour la date de retour : au moins un jour après la date de départ
    $min_retour = $today;
    if (!empty($date_depart)) {
        $min_retour = (new DateTime($date_depart))->modify('+1 day')->format('Y-m-d');
    }
    ?>
    <label>Date de retour : 
        <input type="date" name="date_retour" min="<?= $min_retour ?>" required value="<?= ($date_retour) ?>">
    </label><br><br>

    <h4>Destinations intermédiaires :</h4>
    <div id="destinations_intermediaires">
        <?php
        // Récupère toutes les dates déjà utilisées
        $used_dates = [];
        foreach ($destinations_intermediaires as $d) {
            if (!empty($d['date'])) $used_dates[] = $d['date'];
        }
        // Génère la liste des dates possibles
        $date_start = !empty($date_depart) ? new DateTime($date_depart) : null;
        $date_end = !empty($date_retour) ? new DateTime($date_retour) : null;
        ?>
        <?php foreach ($destinations_intermediaires as $i => $d): ?>
            <div>
                <label>Destination <?= $i+1 ?> :
                    <input type="text" name="destinations_intermediaires[<?= $i ?>][ville]" required value="<?= ($d['ville']) ?>">
                </label>
                <label>Date :
                    <select name="destinations_intermediaires[<?= $i ?>][date]" required>
                        <option value="">Choisir une date</option>
                        <?php
                        if ($date_start && $date_end) {
                            $period = new DatePeriod($date_start, new DateInterval('P1D'), (clone $date_end)->modify('+1 day'));
                            foreach ($period as $dt) {
                                $date_str = $dt->format('Y-m-d');
                                // Bloque la date de départ et la date de retour
                                if ($date_str === $date_depart || $date_str === $date_retour) continue;
                                // On autorise la date si elle n'est pas déjà utilisée OU si c'est la valeur actuelle de ce champ
                                $disabled = (in_array($date_str, $used_dates) && $d['date'] !== $date_str) ? 'disabled' : '';
                                $selected = ($d['date'] === $date_str) ? 'selected' : '';
                                echo "<option value=\"$date_str\" $disabled $selected>$date_str</option>";
                            }
                        }
                        ?>
                    </select>
                </label>
                <button type="submit" name="remove_intermediaire" value="<?= $i ?>">Supprimer</button>
            </div>
        <?php endforeach; ?>
    </div>
    <button type="submit" name="add_intermediaire" value="1">Ajouter une destination intermédiaire</button><br><br>
    <button type="submit">Suivant</button>
</form>

<!-- Formulaire de l'hôtel -->
<?php elseif ($step === 'hotel'): ?>
<h2>Étape 3 : Choisissez vos hôtels pour chaque ville</h2>
<form method="post">
    <?php
    // On affiche la destination principale
    $sejours = $_SESSION['current_destination']['sejours'];
    for ($index = 0; $index < count($sejours) - 1; $index++):
        $sejour = $sejours[$index];
    ?>
        <fieldset>
            <legend><?= ($sejour['ville']) ?> (du <?= ($sejour['date_arrivee']) ?> au <?= ($sejour['date_depart']) ?>)</legend>
            <label>
                <input type="checkbox" name="hotels[<?= $index ?>][aucun]" value="1"
                    <?php if (!empty($_POST['hotels'][$index]['aucun'])) echo 'checked'; ?>>
                Aucun hôtel
            </label>
            <br>
            <select name="hotels[<?= $index ?>][hebergement_type]"
                <?= !empty($_POST['hotels'][$index]['aucun']) ? 'disabled' : 'required' ?>>
                <option value="Auberge de jeunesse">Auberge de jeunesse</option> <!-- Chambres privées, dortoirs -->
                <option value="Location de vacances">Location de vacances</option> <!-- Appartements, studios, maisons, cottages, village vacances, gîtes -->
                <option value="Hôtels">Hôtels</option> <!-- Appart'hôtels, motels -->
                <option value="Camping">Camping</option> <!-- Mobilhomes, chalets, maisons, tentes -->
                <option value="Hébergements insolites">Hébergements insolites</option> <!-- Manoirs, Tours ou Bateaux -->
            </select>
            <select name="hotels[<?= $index ?>][etoiles]"
                <?= !empty($_POST['hotels'][$index]['aucun']) ? 'disabled' : 'required' ?>>
                <option value="Aucune">Aucune étoile</option>
                <option value="1">1 étoile</option>
                <option value="2">2 étoiles</option>
                <option value="3">3 étoiles</option>
                <option value="4">4 étoiles</option>
                <option value="5">5 étoiles</option>
            </select>
            <input type="number" name="hotels[<?= $index ?>][nb_chambres]" min="1" placeholder="Nombre de chambres"
                <?= !empty($_POST['hotels'][$index]['aucun']) ? 'disabled' : 'required' ?>>
            <input type="hidden" name="hotels[<?= $index ?>][date_arrivee]" value="<?= ($sejour['date_arrivee']) ?>">
            <input type="hidden" name="hotels[<?= $index ?>][date_depart]" value="<?= ($sejour['date_depart']) ?>">
        </fieldset>
        <br>
    <?php endfor; ?>
    <button type="submit">Suivant</button>
</form>

<!-- Formulaire des activités -->
<?php elseif ($step === 'activity'): ?>
<h2>Étape 4 : Choisissez les activités pour chaque étape</h2>
<form method="post">
    <?php
    $sejours = $_SESSION['current_destination']['sejours'];
    // On ne propose pas la dernière (ville de retour)
    for ($index = 0; $index < count($sejours) - 1; $index++):
        $sejour = $sejours[$index];
    ?>
        <fieldset>
            <legend><?= ($sejour['ville']) ?> (du <?= ($sejour['date_arrivee']) ?> au <?= ($sejour['date_depart']) ?>)</legend>
            <label><input type="checkbox" name="activities[<?= $index ?>][]" value="Culture"
                <?= (isset($_POST['activities'][$index]) && in_array('Culture', $_POST['activities'][$index])) ? 'checked' : '' ?>> Culture</label><br> <!-- Visite guidée, Atelier d’artisanat, Spectacle et Visite de musées -->
            <label><input type="checkbox" name="activities[<?= $index ?>][]" value="Aventure"
                <?= (isset($_POST['activities'][$index]) && in_array('Aventure', $_POST['activities'][$index])) ? 'checked' : '' ?>> Aventure</label><br> <!-- Randonnée, Plongée-->
            <label><input type="checkbox" name="activities[<?= $index ?>][]" value="Gastronomie"
                <?= (isset($_POST['activities'][$index]) && in_array('Gastronomie', $_POST['activities'][$index])) ? 'checked' : '' ?>> Gastronomie</label><br> <!-- Dégustation de vin, Gastronomie raffinée, gastronomie + {Nom du pays} -->
            <label><input type="checkbox" name="activities[<?= $index ?>][]" value="Détente"
                <?= (isset($_POST['activities'][$index]) && in_array('Détente', $_POST['activities'][$index])) ? 'checked' : '' ?>> Détente</label><br> <!-- Spa, sauna, piscine, croisière, méditation et Yoga -->
            <label><input type="checkbox" name="activities[<?= $index ?>][]" value="Sport"
                <?= (isset($_POST['activities'][$index]) && in_array('Sport', $_POST['activities'][$index])) ? 'checked' : '' ?>> Sport</label><br> <!-- Surf, Ski, VTT et Escalades -->
        </fieldset>
        <br>
    <?php endfor; ?>
    <button type="submit">Suivant</button>
</form>

<!-- Affiche le résumé du circuit -->
<?php elseif ($step === 'summary'): ?>
<?php
$date1 = new DateTime($_SESSION['current_destination']['date_depart']);
$date2 = new DateTime($_SESSION['current_destination']['date_retour']);
$days = $date1->diff($date2)->days;
?>
<h2>Votre circuit</h2>
<p><strong>Nom du circuit :</strong> <?= ($_SESSION['circuit_name']) ?> (pour <?= ($_SESSION['circuit_participant']) ?> personnes)</p>
<ul>
    <li>
        <strong>Ville de départ :</strong> <?= ($_SESSION['current_destination']['ville_depart']) ?> le <?= ($_SESSION['current_destination']['date_depart']); ?><br>
        <strong>Première destination :</strong> <?= ($_SESSION['current_destination']['destination_principale']) ?><br>
        <strong>Destinations intermédiaires :</strong>
        <ul>
            <?php foreach ($_SESSION['current_destination']['destinations_intermediaires'] as $intermediaire): ?>
                <li>
                    Ville : <?= ($intermediaire['ville']) ?> le <?= ($intermediaire['date']) ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <strong>Ville de retour :</strong> <?= ($_SESSION['current_destination']['ville_retour']) ?> le <?= ($_SESSION['current_destination']['date_retour']); ?> (<?php echo $days; ?> jour<?php echo $days > 1 ? 's' : ''; ?>)<br>
        <br>
        <strong>Hébergements et activités :</strong>
        <ul>
            <?php
            $sejours = $_SESSION['current_destination']['sejours'];
            // On affiche tous les séjours sauf le dernier (ville de retour)
            for ($index = 0; $index < count($sejours) - 1; $index++):
                $sejour = $sejours[$index];
            ?>
            <br>
                <li>
                    <strong>Ville :</strong> <?= ($sejour['ville']) ?><br>
                    <strong>Du</strong> <?= ($sejour['date_arrivee']) ?> <strong>au</strong> <?= ($sejour['date_depart']) ?><br>
                    <?php if (!empty($sejour['hotels'])): ?> 
                        <?php foreach ($sejour['hotels'] as $hotel): ?>
                            <?php if (!empty($hotel['aucun'])): ?>
                                Aucun hôtel
                            <?php else: ?>
                                Type : <?= ($hotel['hebergement_type']) ?> (<?= ($hotel['etoiles']) ?> étoiles)<br>
                                Nombre de chambres : <?= ($hotel['nb_chambres']) ?>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        Aucun hôtel
                    <?php endif; ?>
                    <br>
                    <strong>Activités :</strong>
                    <ul>
                        <?php if (!empty($sejour['activities'])): ?>
                            <?php foreach ($sejour['activities'] as $activity): ?>
                                <li><?= ($activity) ?></li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li>Aucune activité</li>
                        <?php endif; ?>
                    </ul>
                </li>
            <?php endfor; ?>
        </ul>
    </li>
</ul>
<a href="?step=name">Créer un nouveau circuit</a>
<?php endif; ?>

</body>
</html>