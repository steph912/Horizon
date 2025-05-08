<?php


session_start();
$_SESSION = array();
session_destroy();
header('location : /../views/user_connection_view.php');
echo "<script>alert('Déconnection réussi, redirection vers la page de connection.');</script>";
?>