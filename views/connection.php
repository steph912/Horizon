<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de connexion</title>
</head>
<body>


<form action ="../controllers/connection_controller.php" method ="POST">
    <input type="email" name="email" placeholder="Veuillez saisir votre email">
    <input type="password" name="password" placeholder="Veuillez saisir votre mot de passe">
    <input type="submit" value="Se connecter" name="Connection">    
</form>

<?php
 $erreur = $_GET['erreur'] ?? 0;
 if ($erreur == 1) {
    echo "<p style ='color:red'>L'email ou le mot de passe est incorrect</p>";
 }
?>

<a href="reset_password.php">Mot de passe oublié ?</a>
 
</body>
</html>