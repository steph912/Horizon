<?php
$prenom = $_POST['prénom'];
$nom = $_POST['nom'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirmpwd = $_POST['confirmpwd'];

if ($password !== $confirmpwd) {
    echo "<script>alert('Les mots de passe ne correspondent pas.');</script>";
    exit;
}

echo "<h1>Inscription réussie !</h1>";
?>

