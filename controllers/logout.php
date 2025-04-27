<?php

session_start();
$_SESSION = array();
session_destroy();
header('location : connexion.php');
echo "<script>alert('Déconnection réussi, redirection vers la page de connection.');</script>";
?>