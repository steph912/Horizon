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
        header('Location: ?step=city');
        exit;
    }
    // Step 2 : Ville et dates
    if ($step === 'city') {
        // Récupère la liste des villes autorisées depuis la base (ou passée à la vue)
        $allowed_cities = array_map(function ($c) {
            return $c['city_name']; }, $cities);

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
                    usort($destinations_intermediaires, function ($a, $b) {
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
                            'date_depart' => $destinations_intermediaires[$i + 1]['date'] ?? $_POST['date_retour'],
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
                    header('Location: ?step=hotel');
                    exit;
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
        header('Location: ?step=activity');
        exit;
    }
    // Step 4 : Récupère et sauvegarde les activités sélectionnées
    if ($step === 'activity') {
        foreach ($_POST['activities'] as $index => $activities) {
            $_SESSION['current_destination']['sejours'][$index]['activities'] = $activities;
        }
        header('Location: ?step=summary');
        exit;
    }
    // Step : Validation du résumé et passage aux offres
    if ($step === 'summary' && isset($_POST['validate_circuit'])) {
        header('Location: ?step=offers');
        exit;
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
    <link rel="stylesheet" href="../public/css/header.css">
    <link rel="stylesheet" href="../public/css/footer.css">
    <style>
        /* Ajoute dans circuit.css ou dans un <style> du <head> */
        .btn-propose {
            background: linear-gradient(90deg, #4b86b4 0%, #2a4d69 100%);
            color: #fff;
            border: none;
            border-radius: 25px;
            padding: 12px 32px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            margin: 20px auto 0 auto;
            display: block;
            box-shadow: 0 2px 8px #b3c6e0;
            transition: background 0.2s, transform 0.2s;
        }

        .btn-propose:hover {
            background: linear-gradient(90deg, #2a4d69 0%, #4b86b4 100%);
            transform: translateY(-2px) scale(1.04);
        }
    </style>
</head>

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
                <?php foreach ($_SESSION['current_destination']['destinations_intermediaires'] as $d): ?>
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
            let activityForm = document.querySelector('form[method="get"]');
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
    $steps = ['name', 'city', 'hotel', 'activity', 'summary', 'offers'];
    $currentIndex = array_search($step, $steps);
    ?>

    <!-- Barre de progression -->
    <div class="progress-bar">
        <?php foreach ($steps as $index => $s): ?>
            <div class="progress-step <?php
            if ($index < $currentIndex)
                echo 'completed';
            elseif ($index == $currentIndex)
                echo 'active';
            ?>"></div>
        <?php endforeach; ?>
    </div>
    <div class="circuit-container">
        <div class="blur-overlay"></div>
        <div class="coming-soon-banner">Fonctionnalité à venir pour le Techday</div>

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
                    if (!empty($d['date']))
                        $used_dates[] = $d['date'];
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
                            <?= $i + 1 ?> :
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
                                        if ($date_str === $date_depart || $date_str === $date_retour)
                                            continue;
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
            $sejours = $_SESSION['current_destination']['sejours'];
            for ($index = 0; $index < count($sejours) - 1; $index++):
                $sejour = $sejours[$index];
                $hotel = !empty($sejour['hotels'][0]) ? $sejour['hotels'][0] : [];
            ?>
                <fieldset>
                    <legend>
                        <?= htmlspecialchars($sejour['ville']) ?> (du
                        <?= htmlspecialchars($sejour['date_arrivee']) ?> au
                        <?= htmlspecialchars($sejour['date_depart']) ?>)
                    </legend>
                    <select name="hotels[<?= $index ?>][hebergement_type]" required>
                        <?php foreach ($allHotelTypes as $type): ?>
                            <option value="<?= $type ?>" <?= (isset($hotel['hebergement_type']) && $hotel['hebergement_type'] == $type) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($type) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="number" name="hotels[<?= $index ?>][nb_chambres]" min="1" max="10" placeholder="Nombre de chambres" required>
                    <label>
                        <input type="checkbox" name="hotels[<?= $index ?>][aucun]" value="1" <?= !empty($hotel['aucun']) ? 'checked' : '' ?>>
                        Aucun hôtel
                    </label>
                    <input type="hidden" name="hotels[<?= $index ?>][date_arrivee]" value="<?= htmlspecialchars($sejour['date_arrivee']) ?>">
                    <input type="hidden" name="hotels[<?= $index ?>][date_depart]" value="<?= htmlspecialchars($sejour['date_depart']) ?>">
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
                $activities = isset($_POST['activities'][$index]) ? $_POST['activities'][$index] : '';
                ?>
                <fieldset>
                    <legend>
                        <?= ($sejour['ville']) ?> (du
                        <?= ($sejour['date_arrivee']) ?> au
                        <?= ($sejour['date_depart']) ?>)
                    </legend>
                    <?php foreach ($allActivities as $act): ?>
                        <label>
                            <input type="radio" name="activities[<?= $index ?>]" value="<?= $act ?>" <?= ($activities == $act) ? 'checked' : '' ?>>
                            <?= $act ?>
                        </label><br>
                    <?php endforeach; ?>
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
        <h1>Voici le résumé de votre circuit</h1>
        <div class="summary-container">
            <form method="post">
                <h2>Informations générales</h2>
                <div class="summary-block">
                    <p><strong>Nom du circuit :</strong> <?= htmlspecialchars($_SESSION['circuit_name']) ?></p>
                    <p><strong>Nombre de participants :</strong> <?= htmlspecialchars($_SESSION['circuit_participant']) ?></p>
                </div>
                <h2>Itinéraire</h2>
                <div class="summary-block">
                    <p><strong>Départ :</strong> <?= htmlspecialchars($_SESSION['current_destination']['ville_depart']) ?> le <?= htmlspecialchars($_SESSION['current_destination']['date_depart']) ?></p>
                    <p><strong>Première destination :</strong> <?= htmlspecialchars($_SESSION['current_destination']['destination_principale']) ?></p>
                    <?php if (!empty($_SESSION['current_destination']['destinations_intermediaires'])): ?>
                        <p><strong>Destinations intermédiaires :</strong>
                            <ul>
                            <?php foreach ($_SESSION['current_destination']['destinations_intermediaires'] as $inter): ?>
                                <li><?= htmlspecialchars($inter['ville']) ?> (<?= htmlspecialchars($inter['date']) ?>)</li>
                            <?php endforeach; ?>
                            </ul>
                        </p>
                    <?php endif; ?>
                    <p><strong>Retour :</strong> <?= htmlspecialchars($_SESSION['current_destination']['ville_retour']) ?> le <?= htmlspecialchars($_SESSION['current_destination']['date_retour']) ?></p>
                </div>
                <h2>Hébergements et activités</h2>
                <div class="summary-block">
                    <?php
                    $sejours = $_SESSION['current_destination']['sejours'];
                    for ($index = 0; $index < count($sejours) - 1; $index++):
                        $sejour = $sejours[$index];
                        $hotel = !empty($sejour['hotels'][0]) ? $sejour['hotels'][0] : [];
                        $activities = !empty($sejour['activities']) ? $sejour['activities'] : '';
                    ?>
                        <fieldset style="margin-bottom: 20px;">
                            <legend>Valider
                                <?= htmlspecialchars($sejour['ville']) ?> (du <?= htmlspecialchars($sejour['date_arrivee']) ?> au <?= htmlspecialchars($sejour['date_depart']) ?>)
                            </legend>
                            <p>
                                <strong>Hébergement :</strong>
                                <?php if (!empty($hotel['aucun'])): ?>
                                    Aucun hôtel réservé
                                <?php else: ?>
                                    <?= isset($hotel['hebergement_type']) ? htmlspecialchars($hotel['hebergement_type']) : 'Non renseigné' ?>
                                    <?php if (!empty($hotel['nb_chambres'])): ?>
                                        - <?= intval($hotel['nb_chambres']) ?> chambre(s)
                                    <?php endif; ?>
                                <?php endif; ?>
                            </p>
                            <p>
                                <strong>Activité :</strong>
                                <?= $activities ? htmlspecialchars($activities) : 'Aucune activité sélectionnée' ?>
                            </p>
                        </fieldset>
                    <?php endfor; ?>
                </div>
                <div class="form-btn-row">
                    <a href="?step=offers" type="submit" name="validate_circuit" >Valider</a>
                    <a href="?step=activity" class="btn-retour">Retour</a>
                </div>
            </form>
            <a href="?step=name">Créer un nouveau circuit</a>
        </div>
    <?php elseif ($step === 'offers'): ?>
        <h1>Voici vos offres de circuit</h1>

        <!-- Affichage des offres de circuit -->
        <?php if (!empty($offre)): ?>
    <div class="offre-summary" style="background:#f9f9f9; border-radius:10px; padding:30px; max-width:700px; margin:30px auto;">
        <h2 style="text-align:center; color:#2a4d69;">
            🚗 Voyage de <?= htmlspecialchars($_SESSION['current_destination']['ville_depart']) ?>
            à <?= htmlspecialchars($_SESSION['current_destination']['ville_retour']) ?>
        </h2>
        <p style="text-align:center;">
            <p><strong>Date de départ :</strong>
            <?= date('d F Y', strtotime($offre["depart"][0]["flight_depart_time"])) ?>
            à <?= date('H:i', strtotime($offre["depart"][0]["flight_depart_time"])) ?>
            <br>
            <strong>Vol aller :</strong>
            <?= htmlspecialchars($offre["depart"][0]["flight_number"]) ?> depuis
            <?= htmlspecialchars($offre["depart"][0]["airport_depart"])?> (<?=htmlspecialchars($offre["depart"][0]['city_depart'])?>)
            → <?= htmlspecialchars($offre["depart"][0]['airport_arrival'])?> (<?= htmlspecialchars($offre['depart'][0]['city_arrival'])?>)
        </p>

        <h3 style="margin-top:30px; color:#4b86b4;">Étapes :</h3>
        <ul style="list-style:none; padding:0;">
            <?php foreach ($offre['sejour'] as $sejour): ?>
                <?php
                    $hotel = !empty($sejour['hotel'][0]['hotel_name']) ? $sejour['hotel'][0] : null;
                    $activities = !empty($sejour['activities']) ? (is_array($sejour['activities']) ? $sejour['activities'] : [$sejour['activities']]) : [];
                    $date_arrivee = !empty($sejour['date_arrivee']) ? date('d F', strtotime($sejour['date_arrivee'])) : '';
                    $date_depart = !empty($sejour['date_depart']) ? date('d F', strtotime($sejour['date_depart'])) : '';
                ?>
                <li style="margin-bottom:30px; background:#fff; border-radius:8px; box-shadow:0 2px 8px #eee; padding:18px;">
                    <span style="font-size:1.2em;"><strong><?= htmlspecialchars($sejour['ville']) ?></strong></span>
                    <?php if ($date_arrivee && $date_depart): ?>
                        <span style="color:#888;">(<?= $date_arrivee ?> au <?= $date_depart ?>)</span>
                    <?php endif; ?>
                    <br>
                    <span style="font-size:1.1em;">🏨 
                        <?php if ($hotel): ?>
                            <?= htmlspecialchars($hotel['hotel_type']) ?>
                            <?= !empty($hotel['hotel_rating']) ? htmlspecialchars($hotel['hotel_rating']) . ' étoiles' : '' ?>
                            <?= !empty($hotel['room_name']) ? '- ' . htmlspecialchars($hotel['room_name']) : '' ?>
                        <?php else: ?>
                            Aucun hôtel
                        <?php endif; ?>
                    </span>
                    <br>
                    <span style="font-size:1.1em;">✈️ Vols :</span>
                    <ul style="margin-left:20px;">
                        <?php if (!empty($sejour['vols'])): ?>
                            <?php foreach ($sejour['vols'] as $vol): ?>
                                <li>
                                    <?= htmlspecialchars($vol['flight_number']) ?> :
                                    <?= date('d F Y', strtotime($vol['flight_depart_time'])) ?> à <?= date('H:i', strtotime($vol['flight_depart_time'])) ?>
                                    de <?= htmlspecialchars($vol['airport_depart']) ?> (<?= htmlspecialchars($vol['city_depart']) ?>)
                                    → <?= htmlspecialchars($vol['airport_arrival']) ?> (<?= htmlspecialchars($vol['city_arrival']) ?>)
                                    arrivée à <?= date('H:i', strtotime($vol['flight_arrive_time'])) ?>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li>Aucun vol</li>
                        <?php endif; ?>
                    </ul>
                    <span style="font-size:1.1em;">⚽ Activités :</span>
                    <ul style="margin-left:20px;">
                        <?php if (!empty($activities) && !empty($activities[0]['activity_name'])): ?>
                            <?php foreach ($activities as $activity): ?>
                                <li>
                                    <?= htmlspecialchars($activity['activity_name']) ?>
                                    <?php if (!empty($activity['start_time']) && !empty($activity['end_time'])): ?>
                                        (<?= htmlspecialchars($activity['start_time']) ?>-<?= htmlspecialchars($activity['end_time']) ?>)
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li>Aucune activité</li>
                        <?php endif; ?>
                    </ul>
                </li>
            <?php endforeach; ?>
        </ul>
        <?php
            // Dernier vol pour le retour
            $last_sejour = end($offre['sejour']);
            $last_vol = !empty($last_sejour['vols']) ? end($last_sejour['vols']) : null;
        ?>
        <p style="text-align:center; margin-top:30px;">
            <strong>Retour à :</strong>
            <?= htmlspecialchars($_SESSION['current_destination']['ville_retour']) ?>
            le <?= date('d F Y', strtotime($_SESSION['current_destination']['date_retour'])) ?>
            <?php if ($last_vol): ?>
                à <?= date('H:i', strtotime($last_vol['flight_arrive_time'])) ?>
                <br>
                <strong>Vol retour :</strong> <?= htmlspecialchars($last_vol['flight_number']) ?>
                depuis <?= htmlspecialchars($last_vol['airport_depart']) ?> (<?= htmlspecialchars($last_vol['city_depart']) ?>)
                → <?= htmlspecialchars($last_vol['airport_arrival']) ?> (<?= htmlspecialchars($last_vol['city_arrival']) ?>)
            <?php endif; ?>
        </p>
    </div>
            <?php else: ?>
                <p>Aucune offre trouvée pour votre circuit.</p>
            <?php endif; ?>
        </div>
        <div class="action-container">
            <div class="form-btn-row">
                <a href="?step=summary" class="btn-retour">Retour au résumé</a>
            </div>
            <button class="btn-propose" onclick="location.reload()">🎲 Proposez-moi un autre circuit</button>
        </div>
    <?php endif;?>
   
    </div>
    <?php require_once __DIR__ . '/footer.php'; ?>

</body>

</html>