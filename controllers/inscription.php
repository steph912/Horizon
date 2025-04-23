<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prenom = $_POST['prénom'] ?? '';
    $nom = $_POST['nom'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmpwd = $_POST['confirmpwd'] ?? '';

    if (empty($password) || empty($confirmpwd)) {
        echo "<script>alert('Le mot de passe ne peut pas être vide.'); window.history.back();</script>";
        exit;
    }

    if ($password !== $confirmpwd) {
        echo "<script>alert('Les mots de passe ne correspondent pas.'); window.history.back();</script>";
        exit;
    }

    echo "<h1>Inscription réussie !</h1>";

} else {
    echo "<p>Accès non autorisé.</p>";
}

/*

Si les identifiants sont valides, l’utilisateur est redirigé vers la gestion de réservation. 

Si les identifiants sont invalides, afficher un message d’erreur descriptif.

Afficher un lien vers le formulaire mot de passe oublié.
*/

?> 

