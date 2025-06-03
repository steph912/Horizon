<?php

// Redirige vers step=name si aucun paramètre step n'est présent dans l'URL
if (!isset($_GET['step'])) {
    header('Location: ?step=name');
    exit;
}

// Réinitialise tout si on recommence un circuit
if (isset($_GET['step']) && $_GET['step'] === 'name') {
    unset($_SESSION['current_destination']);
    unset($_SESSION['circuit_name']);
    unset($_SESSION['circuit_participant']);
}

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
        // Récupère la liste des villes autorisées depuis la base (ou passée à la vue)
        $allowed_cities = array_map(function($c) { return $c['city_name']; }, $cities);

        // Vérifie la ville de départ
        if (!in_array($_POST['ville_depart'], $allowed_cities)) {
            $error = "La ville de départ doit être une ville existante.";
        }
        // Vérifie la première destination
        elseif (!in_array($_POST['destination_principale'], $allowed_cities)) {
            $error = "La première destination doit être une ville existante.";
        }
        // Vérifie la ville de retour
        elseif (!in_array($_POST['ville_retour'], $allowed_cities)) {
            $error = "La ville de retour doit être une ville existante.";
        }
        // Vérifie les destinations intermédiaires
        else {
            foreach (($_POST['destinations_intermediaires'] ?? []) as $d) {
                if (!empty($d['ville']) && !in_array($d['ville'], $allowed_cities)) {
                    $error = "Chaque destination intermédiaire doit être une ville existante.";
                    break;
                }
            }
        }

        // Si erreur, on n'enregistre pas et on affiche le message
        if (!empty($error)) {
            $_POST['destinations_intermediaires'] = $_POST['destinations_intermediaires'] ?? [];
        } else {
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
    // Step 5 : Validation du résumé et passage aux offres
    if ($step === 'summary' && isset($_POST['validate_circuit'])) {
        header('Location: ?step=offers'); exit;
    }
    // Step 6 : Offres
    if ($step === 'offers') {
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Circuit</title>
    <link rel="stylesheet" href="../public/css/circuit.css">
    <link rel="stylesheet" href="../public/css/home.css">
    <link rel="stylesheet" href="../public/css/header.css">
    <link rel="stylesheet" href="../public/css/footer.css">
</head>

<style>
    .progress-bar {
        display: flex;
        margin-bottom: 0px;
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

    #timeline-container {
        margin: 30px 0 30px 0;
        display: flex;
        justify-content: center;
        margin-top: 40px;
    }

    #timeline {
        display: flex;
        align-items: center;
        gap: 0;
        font-family: Arial, sans-serif;
        font-size: 15px;
        background-color: #DDA180;
    }

    .timeline-point {
        width: 18px;
        height: 18px;
        background: #fc9709;
        border-radius: 50%;
        border: 2px solid #fff;
        box-shadow: 0 0 0 2px #fc9709;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        z-index: 2;
    }

    .timeline-label {
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        white-space: nowrap;
        font-size: 13px;
        color: #222;
        background: #fff;
        padding: 2px 6px;
        border-radius: 4px;
        border: 1px solid #eee;
        box-shadow: 0 1px 2px #0001;
    }

    .timeline-bar {
        height: 4px;
        width: 60px;
        background: #fc9709;
        margin: 0 -2px;
        z-index: 1;
    }

    .circuit-container {
        background-color: #DDA180;
        flex-direction: column;
        min-height: 59vh;
        overflow: hidden;
    }

    .circuit-container {
        background-color: #DDA180;
        min-height: 59vh;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .circuit-name {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-top: 40px;
    }

    .circuit-name form {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 40px;
    }

    .circuit-name input[type="text"],
    .circuit-name input[type="number"] {
        background-color: #d3e2ff;
        border: 2px solid #222;
        border-radius: 18px;
        padding: 18px 32px;
        font-size: 1.1rem;
        margin: 0 30px;
        width: 320px;
        text-align: center;
        box-shadow: 0 2px 8px #0001;
        transition: border 0.2s;
    }

    .circuit-name button[type="submit"],
    .action-container button[type="submit"],
    form button[type="submit"],
    .validate-button button[type="submit"],
    button[type="submit"].main-btn {
        background-color: #28a745;
        color: rgb(0, 0, 0);
        border: 2px solid #222;
        border-radius: 18px;
        padding: 18px 60px;
        font-size: 1.2rem;
        text-align: center;
        text-decoration: none;
        cursor: pointer;
        box-shadow: 0 2px 8px #0001;
        transition: background 0.2s, border 0.2s, color 0.2s;
        display: inline-block;
        height: 10px;
        line-height: 5px;
    }

    h1 {
        background-color: #DDA180;
        display: flex;
        justify-content: center;
        overflow: hidden;
        margin-top: 0px;
    }

    .depart-container,
    .firstdestination-container,
    .retour-container {
        flex: 1;
        background: #fff;
        border-radius: 8px;
        padding: 16px;
        margin: 0 4px;
        box-shadow: 0 2px 8px #0001;
        min-width: 0;
    }

    .airport-field-wrapper {
        margin-top: 6px;
        margin-bottom: 6px;
        display: block;
    }

    .summary-container {
        display: flex;
        justify-content: space-between;
    }

    .city-date-container {
        background:rgb(226, 217, 118);
        margin-left: 80px;
        align-items: center;
        border background:black;
        border: 2px solid #222;
        border-radius: 8px;
    }

    .desti-inter-container {
        background:rgb(226, 217, 118);
        border background:black;
        border: 2px solid #222;
        border-radius: 8px;
    }

    .hebergement-activity-container {
        background:rgb(226, 217, 118);
        margin-right: 80px;
        border background:black;
        border: 2px solid #222;
        border-radius: 8px;
    }

    .validate-button {
        display: flex;
        justify-content: center;
        margin-top: 5px;
    }

    h4 {
        display: flex;
        justify-content: center;
    }

    .form-btn-row {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 30px;
        margin-top: 30px;
    }

    .form-btn-row button[type="submit"] {
        background-color: #28a745;
        color: rgb(0, 0, 0);
        border: 2px solid #222;
        border-radius: 18px;
        padding: 18px 60px;
        font-size: 1.2rem;
        text-align: center;
        text-decoration: none;
        cursor: pointer;
        box-shadow: 0 2px 8px #0001;
        transition: background 0.2s, border 0.2s, color 0.2s;
        display: inline-block;
        height: 10px;
        line-height: 5px;
    }

    .form-btn-row .btn-retour {
        min-width: 180px;
        font-size: 1.1rem;
        border-radius: 18px;
        border: 2px solid #222;
        box-shadow: 0 2px 8px #0001;
        transition: background 0.2s, border 0.2s, color 0.2s;
        display: inline-block;
        height: 48px;
        line-height: 48px;
        vertical-align: middle;
    }

    .form-btn-row button[type="submit"] {
        background-color: #28a745;
        color: #000;
        cursor: pointer;
    }

    .form-btn-row .btn-retour {
        background-color: #fff;
        color: #000;
        cursor: pointer;
        text-align: center;
        text-decoration: none;
    }

    .desti-inter-container2 {
        display:flex;
        justify-content:center;
        flex-direction:column;
        max-width: 300px;
        margin: 0 auto;  
    }

    .offre-container {
        display:flex;
        justify-content:center;
    }
</style>

<script>

    // La date de retour doit être au moins le lendemain de la date de départ
    document.addEventListener("DOMContentLoaded", function () {
        const startDate = document.getElementById("date_depart");
        const endDate = document.getElementById("date_retour");
        function updateMinRetour() {
            if (startDate.value) {
                // Calcule la date minimum de retour (lendemain du départ)
                let minRetour = new Date(startDate.value);
                minRetour.setDate(minRetour.getDate() + 1);
                endDate.min = minRetour.toISOString().split('T')[0];
                // Si la date de retour choisie est trop tôt, la corrige
                if (endDate.value < endDate.min) {
                    endDate.value = endDate.min;
                }
            } else {
                endDate.min = startDate.min;
            }
        }
        startDate.addEventListener("change", updateMinRetour);
        updateMinRetour(); // Initialisation au chargement
    });

    // Désactive les choix d'hôtel si "Aucun hôtel" est coché
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('input[type=checkbox][name^="hotels"]').forEach(function (checkbox) {
            checkbox.addEventListener('change', function () {
                const fieldset = this.closest('fieldset');
                const selects = fieldset.querySelectorAll('select');
                const number = fieldset.querySelector('input[type=number]');
                if (this.checked) {
                    // Si "Aucun hôtel" coché, désactive les autres champs
                    selects.forEach(s => { s.disabled = true; s.required = false; });
                    if (number) { number.disabled = true; number.required = false; }
                } else {
                    // Sinon, réactive les champs
                    selects.forEach(s => { s.disabled = false; s.required = true; });
                    if (number) { number.disabled = false; number.required = true; }
                }
            });
            checkbox.dispatchEvent(new Event('change')); // Applique l'état au chargement
        });
    });

    // Génère les étapes de la timeline (affichage du parcours)
    function getTimelineSteps() {
        // Si on est à l'étape 1 (nom du circuit), on ne montre rien
        if (window.location.search.includes('step=name')) return [];
        // Récupère les valeurs des champs (si présents) ou depuis PHP (pour le résumé)
        let ville_depart = document.querySelector('input[name="ville_depart"]')?.value || "<?= isset($_SESSION['current_destination']['ville_depart']) ? addslashes($_SESSION['current_destination']['ville_depart']) : '' ?>";
        let destination_principale = document.querySelector('input[name="destination_principale"]')?.value || "<?= isset($_SESSION['current_destination']['destination_principale']) ? addslashes($_SESSION['current_destination']['destination_principale']) : '' ?>";
        let ville_retour = document.querySelector('input[name="ville_retour"]')?.value || "<?= isset($_SESSION['current_destination']['ville_retour']) ? addslashes($_SESSION['current_destination']['ville_retour']) : '' ?>";
        // Destinations intermédiaires
        let intermediaires = [];
        let interInputs = document.querySelectorAll('input[name^="destinations_intermediaires"]');
        if (interInputs.length > 0) {
            // On prend les villes saisies dans le formulaire
            document.querySelectorAll('input[name^="destinations_intermediaires"][name$="[ville]"]').forEach(input => {
                if (input.value) intermediaires.push(input.value);
            });
        } else {
        // Sinon, on prend celles de la session PHP (pour le résumé)
        <?php if (isset($_SESSION['current_destination']['destinations_intermediaires'])): ?>
        <?php foreach($_SESSION['current_destination']['destinations_intermediaires'] as $d): ?>
                intermediaires.push("<?= addslashes($d['ville']) ?>");
        <?php endforeach; ?>
        <?php endif; ?>
    }
        // Timeline steps
        let steps = [];
        if (ville_depart) steps.push({ label: "Départ : " + ville_depart });
        if (destination_principale) steps.push({ label: "Principale : " + destination_principale });
        intermediaires.forEach((v, i) => {
            if (v) steps.push({ label: "Intermédiaire : " + v });
        });
        if (ville_retour) steps.push({ label: "Retour : " + ville_retour });
        return steps;
    }

    // Affiche la timeline graphique du circuit
    function renderTimeline() {
        let steps = getTimelineSteps();
        let timeline = document.getElementById('timeline');
        timeline.innerHTML = '';
        steps.forEach((step, i) => {
            // Point de la timeline
            let point = document.createElement('div');
            point.className = 'timeline-point';
            // Label du point
            let label = document.createElement('div');
            label.className = 'timeline-label';
            label.innerText = step.label;
            // Alterne le label en haut/en bas
            if (i % 2 === 0) {
                label.style.top = '-35px';
            } else {
                label.style.top = '28px';
            }
            point.appendChild(label);
            timeline.appendChild(point);
            // Barre entre les points (sauf après le dernier)
            if (i < steps.length - 1) {
                let bar = document.createElement('div');
                bar.className = 'timeline-bar';
                timeline.appendChild(bar);
            }
        });
    }

    // Rafraîchit la timeline à chaque modification des champs de ville
    document.addEventListener('DOMContentLoaded', function () {
        renderTimeline();
        document.body.addEventListener('input', function (e) {
            if (e.target.matches('input[name="ville_depart"], input[name="destination_principale"], input[name="ville_retour"], input[name^="destinations_intermediaires"]')) {
                renderTimeline();
            }
        });
    });

    // Gestion des activités : désactive les autres si "Aucune activité" est coché (étape activité)
    document.addEventListener('DOMContentLoaded', function () {
        // Vérifie qu'on est bien sur l'étape "activity"
        if (window.location.search.includes('step=activity')) {
            document.querySelectorAll('fieldset').forEach(function (fieldset) {
                let checkboxes = fieldset.querySelectorAll('input[type=checkbox][name^="activities"]');
                let noneBox = Array.from(checkboxes).find(cb => cb.value === "Aucune activité");
                if (!noneBox) return;

                // Quand on coche/décoche "Aucune activité", grise les autres
                noneBox.addEventListener('change', function () {
                    checkboxes.forEach(cb => {
                        if (cb !== noneBox) {
                            cb.disabled = noneBox.checked;
                            if (noneBox.checked) cb.checked = false;
                        }
                    });
                });

                // Quand on coche une autre activité, décoche "Aucune activité"
                checkboxes.forEach(cb => {
                    if (cb === noneBox) return;
                    cb.addEventListener('change', function () {
                        if (cb.checked) noneBox.checked = false;
                    });
                });

                // Initialisation à l'ouverture de la page
                if (noneBox.checked) {
                    checkboxes.forEach(cb => {
                        if (cb !== noneBox) cb.disabled = true;
                    });
                }
            });

            // Validation du formulaire activité : au moins une case cochée, et pas de conflit
            let activityForm = document.querySelector('form[method="post"]');
            if (activityForm) {
                activityForm.addEventListener('submit', function (e) {
                    let valid = true;
                    let errorMsg = '';
                    document.querySelectorAll('fieldset').forEach(function (fieldset) {
                        let checkboxes = fieldset.querySelectorAll('input[type=checkbox][name^="activities"]');
                        let checked = Array.from(checkboxes).filter(cb => cb.checked);
                        let noneBox = Array.from(checkboxes).find(cb => cb.value === "Aucune activité");
                        let checkedOther = checked.filter(cb => cb.value !== "Aucune activité");
                        // Si aucune case cochée
                        if (checked.length === 0) {
                            valid = false;
                            errorMsg = "Veuillez cocher au moins une activité ou 'Aucune activité' pour chaque étape.";
                        }
                        // Si "Aucune activité" ET une autre activité sont cochées
                        if (noneBox && noneBox.checked && checkedOther.length > 0) {
                            valid = false;
                            errorMsg = "Vous ne pouvez pas cocher 'Aucune activité' et une autre activité en même temps.";
                        }
                    });
                    if (!valid) {
                        e.preventDefault();
                        alert(errorMsg);
                    }
                });
            }
        }
    });

    // Même logique pour le résumé : désactive les autres activités si "Aucune activité" est cochée
    document.addEventListener('DOMContentLoaded', function () {
        // Cible uniquement le résumé
        if (window.location.search.includes('step=summary')) {
            document.querySelectorAll('fieldset').forEach(function (fieldset) {
                let checkboxes = fieldset.querySelectorAll('input[type=checkbox][name^="activities"]');
                let noneBox = Array.from(checkboxes).find(cb => cb.value === "Aucune activité");
                if (!noneBox) return;

                // Quand on coche/décoche "Aucune activité", grise les autres
                noneBox.addEventListener('change', function () {
                    checkboxes.forEach(cb => {
                        if (cb !== noneBox) {
                            cb.disabled = noneBox.checked;
                            if (noneBox.checked) cb.checked = false;
                        }
                    });
                });

                // Quand on coche une autre activité, décoche "Aucune activité"
                checkboxes.forEach(cb => {
                    if (cb === noneBox) return;
                    cb.addEventListener('change', function () {
                        if (cb.checked) noneBox.checked = false;
                    });
                });

                // Initialisation à l'ouverture de la page
                if (noneBox.checked) {
                    checkboxes.forEach(cb => {
                        if (cb !== noneBox) cb.disabled = true;
                    });
                }
            });
        }
    });

    // Gestion dynamique des champs aéroport selon la ville choisie
    document.addEventListener('DOMContentLoaded', function () {
        // Pour chaque champ ville, ajoute le champ aéroport associé
        let villes = [
            { selector: 'input[name="ville_depart"]', airport: 'airport_depart' },
            { selector: 'input[name="destination_principale"]', airport: 'airport_principale' },
            { selector: 'input[name="ville_retour"]', airport: 'airport_retour' }
        ];
        villes.forEach(v => {
            let input = document.querySelector(v.selector);
            if (input) {
                input.addEventListener('change', function () {
                    updateAirportField(this, v.airport);
                });
                if (input.value) updateAirportField(input, v.airport);
            }
        });

        // Pour les destinations intermédiaires
        document.querySelectorAll('input[name^="destinations_intermediaires"][name$="[ville]"]').forEach(function (input, i) {
            input.addEventListener('change', function () {
                updateAirportField(this, `destinations_intermediaires[${i}][airport]`);
            });
            if (input.value) updateAirportField(input, `destinations_intermediaires[${i}][airport]`);
        });
    });

    // Fonction qui ajoute ou met à jour le champ aéroport à côté du champ ville
    function updateAirportField(cityInput, airportFieldName) {
        // Trouve le parent pour ajouter le champ
        let container = cityInput.parentNode;

        // Supprime l'ancien champ aéroport s'il existe
        let old = container.querySelector('.airport-field-wrapper');
        if (old) old.remove();

        let cityName = cityInput.value;
        let cityId = window.CITIES[cityName];
        if (!cityId || !window.AIRPORTS_BY_CITY[cityId]) return;

        let airports = window.AIRPORTS_BY_CITY[cityId];

        // Crée un wrapper pour le champ aéroport
        let wrapper = document.createElement('div');
        wrapper.className = 'airport-field-wrapper';

        // Label "Aéroport :"
        let label = document.createElement('span');
        label.textContent = "Aéroport : ";
        label.className = 'airport-field-label';
        wrapper.appendChild(label);

        // Champ input ou select
        let field;
        if (airports.length === 1) {
            field = document.createElement('input');
            field.type = 'text';
            field.className = 'airport-field';
            field.name = airportFieldName;
            field.value = airports[0].airport_name;
            field.readOnly = true;
        } else {
            field = document.createElement('select');
            field.className = 'airport-field';
            field.name = airportFieldName;
            airports.forEach(ap => {
                let opt = document.createElement('option');
                opt.value = ap.airport_name;
                opt.textContent = ap.airport_name;
                field.appendChild(opt);
            });
        }
        wrapper.appendChild(field);

        // Ajoute le champ aéroport juste après le champ ville
        if (cityInput.nextSibling) {
            container.insertBefore(wrapper, cityInput.nextSibling);
        } else {
            container.appendChild(wrapper);
        }
    }

    // Récupère les data airport et city pour les mettre en tableau
    window.AIRPORTS_BY_CITY = <?= json_encode($airports_by_city) ?>;
    window.CITIES = <?= json_encode(array_column($cities, 'city_id', 'city_name')) ?>;
</script>

<body>
    <?php require_once __DIR__ . '/header.php'; ?>

    <?php
// Liste des étapes pour la barre de progression
$steps = ['name', 'city', 'hotel', 'activity','summary', 'offers'];
$currentIndex = array_search($step, $steps);
?>

    <!-- Barre de progression -->
    <div class="progress-bar">
        <?php foreach ($steps as $index => $s): ?>
        <div class="progress-step <?php
            if ($index < $currentIndex) echo 'completed';
            elseif ($index == $currentIndex) echo 'active';
        ?>"></div>
        <?php endforeach; ?>
    </div>
    <div class="circuit-container">

        <!-- Timeline du circuit -->
        <?php if ($step !== 'offers'): ?>
        <div id="timeline-container">
            <div id="timeline"></div>
        </div>

        <datalist id="city-list">
            <?php foreach ($cities as $city): ?>
            <option value="<?= ($city['city_name']) ?>">
                <?php endforeach; ?>
        </datalist>

        <?php endif; ?>
        <!-- Formulaire du nom du circuit -->
        <?php if ($step === 'name'): ?>
        <h1>Étape 1 : Donnez un nom à votre circuit</h1>
        <div class="circuit-name">
            <form method="post">
                <div style="display:flex; gap:60px;">
                    <input type="text" name="circuit_name" placeholder="Entrez un nom pour votre circuit" required>
                    <input type="number" name="circuit_participant" placeholder="Entrez le nombre de participants"
                        required>
                </div>
                <button type="submit">Valider</button>
            </form>
        </div>

    </div>
    <!-- Formulaire des villes + dates -->
    <?php elseif ($step === 'city'): ?>
    <h1>Étape 2 : Destinations et dates</h1>
    <?php if (!empty($error)): ?>
    <div style="color:red">
        <?= ($error) ?>
    </div>
    <?php endif; ?>
    <div class="form-container">
        <form style="display:flex;" method="post">
            <?php
    $today = date('Y-m-d');
    $date_depart = $_POST['date_depart'] ?? '';
    $date_retour = $_POST['date_retour'] ?? '';
    $destinations_intermediaires = $_POST['destinations_intermediaires'] ?? [];
    ?>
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
            <div class="depart-container">
                <label>Ville de départ :
                    <input type="text" name="ville_depart" list="city-list" required
                        value="<?= ($_POST['ville_depart'] ?? '') ?>">
                </label><br>
                <label>Date de départ : <input type="date" name="date_depart" min="<?= $today ?>" required
                        value="<?= ($date_depart) ?>"></label><br>
            </div>
            <div class="firstdestination-container">
                <label>Première destination :
                    <input type="text" name="destination_principale" list="city-list" required
                        value="<?= ($_POST['destination_principale'] ?? '') ?>">
                </label><br>
            </div>
            <div class="retour-container">
                <label>Ville de retour :
                    <input type="text" name="ville_retour" list="city-list" required
                        value="<?= ($_POST['ville_retour'] ?? '') ?>">
                </label><br>
                <?php
    // Calcule le min pour la date de retour : au moins un jour après la date de départ
    $min_retour = $today;
    if (!empty($date_depart)) {
        $min_retour = (new DateTime($date_depart))->modify('+1 day')->format('Y-m-d');
    }
    ?>
                <label>Date de retour :
                    <input type="date" name="date_retour" min="<?= $min_retour ?>" required
                        value="<?= ($date_retour) ?>">
                </label><br><br>
            </div>
    </div>
    <div class="desti-inter-container2">
        <h4>Destinations intermédiaires :</h4>
        <div id="destinations_intermediaires">
            <?php
        $destinations_intermediaires = $_POST['destinations_intermediaires'] ?? [];
        ?>
            <?php foreach ($destinations_intermediaires as $i => $d): ?>
            <div>
                <label>Destination
                    <?= $i+1 ?> :
                    <input type="text" name="destinations_intermediaires[<?= $i ?>][ville]" list="city-list" required
                        value="<?= ($d['ville']) ?>">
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
                                // On autorise la date si elle n'est pas déjà utilisée ou si c'est la valeur actuelle de ce champ
                                $disabled = (in_array($date_str, $used_dates) && $d['date'] !== $date_str) ? 'disabled' : '';
                                $selected = ($d['date'] === $date_str) ? 'selected' : '';
                                echo "<option value=\"$date_str\" $disabled $selected>$date_str</option>";
                            }
                        }
                        ?>
                    </select>
                </label>
                <button type="submit" name="remove_intermediaire" value="<?= $i ?>">Supprimer</button>
        <?php endforeach; ?>
    </div>
    <button type="submit" name="add_intermediaire" value="1">Ajouter une destination intermédiaire</button>
</div>
    <div class="form-btn-row">
        <button type="submit">Suivant</button>
        <a href="?step=name" class="btn-retour">Retour</a>
    </form>
    </div>  
                    </div>

    <!-- Formulaire de l'hôtel -->
    <?php elseif ($step === 'hotel'): ?>
    <h1>Étape 3 : Choisissez vos hôtels pour chaque ville</h1>
    <form method="post">
        <?php
    // On affiche la destination principale
    $sejours = $_SESSION['current_destination']['sejours'];
    for ($index = 0; $index < count($sejours) - 1; $index++):
        $sejour = $sejours[$index];
    ?>
        <fieldset>
            <legend>
                <?= ($sejour['ville']) ?> (du
                <?= ($sejour['date_arrivee']) ?> au
                <?= ($sejour['date_depart']) ?>)
            </legend>
            <label>
                <input type="checkbox" name="hotels[<?= $index ?>][aucun]" value="1" <?php if
                    (!empty($_POST['hotels'][$index]['aucun'])) echo 'checked' ; ?>>
                Aucun hôtel
            </label>
            <br>
            <select name="hotels[<?= $index ?>][hebergement_type]" <?=!empty($_POST['hotels'][$index]['aucun'])
                ? 'disabled' : 'required' ?>>
                <option value="Auberge de jeunesse">Auberge de jeunesse</option> <!-- Chambres privées, dortoirs -->
                <option value="Location de vacances">Location de vacances</option>
                <!-- Appartements, studios, maisons, cottages, village vacances, gîtes -->
                <option value="Hôtels">Hôtels</option> <!-- Appart'hôtels, motels -->
                <option value="Camping">Camping</option> <!-- Mobilhomes, chalets, maisons, tentes -->
                <option value="Hébergements insolites">Hébergements insolites</option>
                <!-- Manoirs, Tours ou Bateaux -->
            </select>
            <select name="hotels[<?= $index ?>][etoiles]" <?=!empty($_POST['hotels'][$index]['aucun']) ? 'disabled'
                : 'required' ?>>
                <option value="Aucune">Aucune étoile</option>
                <option value="1">1 étoile</option>
                <option value="2">2 étoiles</option>
                <option value="3">3 étoiles</option>
                <option value="4">4 étoiles</option>
                <option value="5">5 étoiles</option>
            </select>
            <input type="number" name="hotels[<?= $index ?>][nb_chambres]" min="1" placeholder="Nombre de chambres"
                <?=!empty($_POST['hotels'][$index]['aucun']) ? 'disabled' : 'required' ?>>
            <input type="hidden" name="hotels[<?= $index ?>][date_arrivee]" value="<?= ($sejour['date_arrivee']) ?>">
            <input type="hidden" name="hotels[<?= $index ?>][date_depart]" value="<?= ($sejour['date_depart']) ?>">
        </fieldset>
        <br>
        <?php endfor; ?>
        <div class="form-btn-row">
            <button type="submit">Suivant</button>
            <a href="?step=city" class="btn-retour">Retour</a>
        </div>
    </form>

    <!-- Formulaire des activités -->
    <?php elseif ($step === 'activity'): ?>
    <h1>Étape 4 : Choisissez les activités pour chaque destination</h1>
    <form method="post">
        <?php
    $sejours = $_SESSION['current_destination']['sejours'];
    // On ne propose pas la la ville de retour
    for ($index = 0; $index < count($sejours) - 1; $index++):
        $sejour = $sejours[$index];
        $checked = isset($_POST['activities'][$index]) ? $_POST['activities'][$index] : [];
    ?>
        <fieldset>
            <legend>
                <?= ($sejour['ville']) ?> (du
                <?= ($sejour['date_arrivee']) ?> au
                <?= ($sejour['date_depart']) ?>)
            </legend>
            <label><input type="checkbox" name="activities[<?= $index ?>][]" value="Culture" <?=in_array('Culture',
                    $checked) ? 'checked' : '' ?>> Culture</label><br>
            <label><input type="checkbox" name="activities[<?= $index ?>][]" value="Aventure" <?=in_array('Aventure',
                    $checked) ? 'checked' : '' ?>> Aventure</label><br>
            <label><input type="checkbox" name="activities[<?= $index ?>][]" value="Gastronomie"
                    <?=in_array('Gastronomie', $checked) ? 'checked' : '' ?>> Gastronomie</label><br>
            <label><input type="checkbox" name="activities[<?= $index ?>][]" value="Détente" <?=in_array('Détente',
                    $checked) ? 'checked' : '' ?>> Détente</label><br>
            <label><input type="checkbox" name="activities[<?= $index ?>][]" value="Sport" <?=in_array('Sport',
                    $checked) ? 'checked' : '' ?>> Sport</label><br>
            <label><input type="checkbox" name="activities[<?= $index ?>][]" value="Aucune activité" <?=in_array('Aucune
                    activité', $checked) ? 'checked' : '' ?>> Aucune activité</label><br>
        </fieldset>
        <br>
        <?php endfor; ?>
        <div class="form-btn-row">
            <button type="submit">Suivant</button>
            <a href="?step=hotel" class="btn-retour">Retour</a>
        </div>
    </form>

    <!-- Affiche le résumé du circuit -->
    <?php elseif ($step === 'summary'): ?>
    <h1>Voici le résumé de votre circuit, voulez vous le modifier ou le valider pour passer à la recherches d'offres
    </h1>
    <div class="summary-container">
        <div class="city-date-container">
            <h4>Date et villes de votre circuit :</h4>
            <form method="post">
                <input type="hidden" name="step" value="validate">
                <label>Nom du circuit :
                    <input type="text" name="circuit_name" value="<?= ($_SESSION['circuit_name']) ?>" required>
                </label>
                <br>
                <label>Nombre de participants :
                    <input type="number" name="circuit_participant" value="<?= ($_SESSION['circuit_participant']) ?>"
                        required>
                </label>
                <br>
                <label>Ville de départ :
                    <input type="text" name="ville_depart" list="city-list"
                        value="<?= ($_SESSION['current_destination']['ville_depart']) ?>" required>
                </label>
                <label>Date de départ :
                    <input type="date" name="date_depart"
                        value="<?= ($_SESSION['current_destination']['date_depart']) ?>" required>
                </label>
                <br>
                <label>Première destination :
                    <input type="text" name="destination_principale" list="city-list"
                        value="<?= ($_SESSION['current_destination']['destination_principale']) ?>" required>
                </label>
                <br>
                <label>Ville de retour :
                    <input type="text" name="ville_retour" list="city-list"
                        value="<?= ($_SESSION['current_destination']['ville_retour']) ?>" required>
                </label>
                <label>Date de retour :
                    <input type="date" name="date_retour"
                        value="<?= ($_SESSION['current_destination']['date_retour']) ?>" required>
                </label>
        </div>
        <div class="desti-inter-container">
            <h4>Destinations intermédiaires :</h4>
            <div id="destinations_intermediaires">
                <?php foreach ($_SESSION['current_destination']['destinations_intermediaires'] as $i => $intermediaire): ?>
                <div>
                    <label>Ville :
                        <input type="text" name="destinations_intermediaires[<?= $i ?>][ville]" list="city-list"
                            value="<?= ($intermediaire['ville']) ?>">
                    </label>
                    <label>Date :
                        <input type="date" name="destinations_intermediaires[<?= $i ?>][date]"
                            value="<?= ($intermediaire['date']) ?>">
                    </label>
                </div>

                <?php endforeach; ?>
            </div>
        </div>
        <div class="hebergement-activity-container">
            <h4>Hébergements et activités de votre circuit :</h4>
            <?php
    
    $sejours = $_SESSION['current_destination']['sejours'];
    for ($index = 0; $index < count($sejours) - 1; $index++):
        $sejour = $sejours[$index];
        $hotel = !empty($sejour['hotels'][0]) ? $sejour['hotels'][0] : [];
        $activities = !empty($sejour['activities']) ? $sejour['activities'] : [];
    ?>
            <fieldset>
                <legend>
                    <?= ($sejour['ville']) ?> (du
                    <?= ($sejour['date_arrivee']) ?> au
                    <?= ($sejour['date_depart']) ?>)
                </legend>
                <label>
                    <input type="checkbox" name="hotels[<?= $index ?>][aucun]" value="1" <?=!empty($hotel['aucun'])
                        ? 'checked' : '' ?>>
                    Aucun hôtel
                </label>
                <select name="hotels[<?= $index ?>][hebergement_type]" <?=!empty($hotel['aucun']) ? 'disabled' : '' ?>>
                    <option value="Auberge de jeunesse" <?=(isset($hotel['hebergement_type']) &&
                        $hotel['hebergement_type']=='Auberge de jeunesse' ) ? 'selected' : '' ?>>Auberge de jeunesse
                    </option>
                    <option value="Location de vacances" <?=(isset($hotel['hebergement_type']) &&
                        $hotel['hebergement_type']=='Location de vacances' ) ? 'selected' : '' ?>>Location de vacances
                    </option>
                    <option value="Hôtels" <?=(isset($hotel['hebergement_type']) && $hotel['hebergement_type']=='Hôtels'
                        ) ? 'selected' : '' ?>>Hôtels</option>
                    <option value="Camping" <?=(isset($hotel['hebergement_type']) &&
                        $hotel['hebergement_type']=='Camping' ) ? 'selected' : '' ?>>Camping</option>
                    <option value="Hébergements insolites" <?=(isset($hotel['hebergement_type']) &&
                        $hotel['hebergement_type']=='Hébergements insolites' ) ? 'selected' : '' ?>>Hébergements
                        insolites</option>
                </select>
                <select name="hotels[<?= $index ?>][etoiles]" <?=!empty($hotel['aucun']) ? 'disabled' : '' ?>>
                    <option value="Aucune" <?=(isset($hotel['etoiles']) && $hotel['etoiles']=='Aucune' ) ? 'selected'
                        : '' ?>>Aucune étoile</option>
                    <option value="1" <?=(isset($hotel['etoiles']) && $hotel['etoiles']=='1' ) ? 'selected' : '' ?>>1
                        étoile</option>
                    <option value="2" <?=(isset($hotel['etoiles']) && $hotel['etoiles']=='2' ) ? 'selected' : '' ?>>2
                        étoiles</option>
                    <option value="3" <?=(isset($hotel['etoiles']) && $hotel['etoiles']=='3' ) ? 'selected' : '' ?>>3
                        étoiles</option>
                    <option value="4" <?=(isset($hotel['etoiles']) && $hotel['etoiles']=='4' ) ? 'selected' : '' ?>>4
                        étoiles</option>
                    <option value="5" <?=(isset($hotel['etoiles']) && $hotel['etoiles']=='5' ) ? 'selected' : '' ?>>5
                        étoiles</option>
                </select>
                <input type="number" name="hotels[<?= $index ?>][nb_chambres]" min="1" placeholder="Nombre de chambres"
                    value="<?= isset($hotel['nb_chambres']) ? ($hotel['nb_chambres']) : '' ?>"
                    <?=!empty($hotel['aucun']) ? 'disabled' : '' ?>>
                <br>
                <strong>Activités :</strong><br>
                <?php
            $allActivities = ['Culture', 'Aventure', 'Gastronomie', 'Détente', 'Sport', 'Aucune activité'];
            foreach ($allActivities as $act):
            ?>
                <label>
                    <input type="checkbox" name="activities[<?= $index ?>][]" value="<?= $act ?>" <?=in_array($act,
                        $activities) ? 'checked' : '' ?>>
                    <?= $act ?>
                </label>
                <?php endforeach; ?>
            </fieldset>
            <br>
            <?php endfor; ?>
        </div>
    </div>
    <div class="form-btn-row">
        <button type="submit" name="validate_circuit" value="1">Valider</button>
        <a href="?step=activity" class="btn-retour">Retour</a>
    </div>
    </form>
    <a href="?step=name">Créer un nouveau circuit</a>
    </div>
    </div>
    </div>
    <?php elseif ($step === 'offers'): ?>
    <h1>Voici vos offres de circuit</h1>

    <?php if (!empty($offre['vols']) || !empty($offre['hotels']) || !empty($offre['activities'])): ?>
        <div class ="offre-container">
    <div id="offres-list">
        <a href="./circuit_details_controller.php">Offre n°1</a>
    </div>
    <?php else: ?>
    <p>Aucune offre trouvée pour votre circuit.</p>
    <?php endif; ?>
    </div>
    <div class="action-container">
        <div class="form-btn-row">
            <a href="?step=summary" class="btn-retour">Retour au résumé</a>
        </div>
    </div>
    <?php endif; ?>
    </div>
    <?php require_once __DIR__ . '/footer.php'; ?>

</body>

</html>