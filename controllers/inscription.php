<?php
require_once __DIR__ . '/../models/user_model.php';

$prenom = $_POST['prénom'];
$nom = $_POST['nom'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirmpwd = $_POST['confirmpwd'];

if ($password !== $confirmpwd) {
    echo "<script>alert('Les mots de passe ne correspondent pas.');</script>";
    exit;
}

$done = createUser($prenom, $nom, $email, $password);

if ($done) {
    echo "<h1>Inscription réussie !</h1>";
} else {
    echo "<h1>Erreur lors de l'inscription.</h1>";
}

