<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
</head>
<body>
    
<h1>Inscription</h1>

<form action ="../controllers/inscription.php" method ="POST">
    <label for="prénom">Prénom :</label>
    <input type="text" name="prénom" placeholder="Veuillez saisir votre prénom" required>
    <br/>
    <label for="nom">Nom :</label>
    <input type="text" name="nom" placeholder="Veuillez saisir votre nom" required>
    <br/>
    <label for="email">Adresse e-Mail :</label>
    <input type="text" name="email" placeholder="Veuillez saisir votre adresse e-mail" required>
    <br/>
    <label for ="password">Mot de passe :</label>
    <input type="text" name="pwd" pattern="(?=.*[A-Z])(?=.*[!@#$%^&*(),.?\&quot:{}|<>])" minlength="10" placeholder="Confirmez votre mot de passe">
    <br/>
    <label for ="confirmpwd">Confirmez votre mot de passe :</label>
    <input type="text" name="confirmpwd" pattern="(?=.*[A-Z])(?=.*[!@#$%^&*(),.?\&quot:{}|<>])" minlength="10" placeholder="Confirmez votre mot de passe">
    <br/>
    <input type="submit" value="M'inscrire" name="Inscription">    
</form>

</body>
</html>