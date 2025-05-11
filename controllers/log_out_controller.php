<?php

session_destroy();
header('Location: ../views/home_view.php');
echo "<script>alert('Déconnection réussi, redirection vers la page de connection.');</script>";
