<?php
require_once __DIR__ . '/../models/user_model.php';

//declare error variables to display error later
$error = '';
$success = '';

$prenom = $_POST['prénom'];
$nom = $_POST['nom'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirmpwd = $_POST['confirmpwd'];

if ($password !== $confirmpwd) {
    $error = 'Les mots de passe ne correspondent pas';
    require_once __DIR__ . '/../views/user_register_view.php'; 
} else {
    $done = createUser($prenom, $nom, $email, $password);
    
    if ($done) {
        $success = 'Inscription réussie ! Vous pouvez maintenant vous connecter.';
    } else {
        $error = "Erreur lors de l\'inscription.";
    }
    require_once __DIR__ . '/../views/user_connection_view.php';
};



