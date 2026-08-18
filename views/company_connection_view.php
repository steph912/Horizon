<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="/horizon/public/css/company_form.css">
    <link rel="stylesheet" href="/horizon/public/css/header_form.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connection to Company Space</title>
</head>
<body>

    <?php require_once __DIR__ . '/header_form.php'; ?>

    <div class="form-connection">
        <h1>Connexion Entreprise</h1>
    <?php
    $erreur = $_GET['erreur'] ?? 0;
    if ($erreur == 1) {
        echo "<p style ='color:red'>L'email ou le mot de passe est incorrect</p>";
    }
    ?>
    <form action="/horizon/controllers/company_connection_controllers.php" method="POST">
        <label for="company_name">Company name:</label>
        <input type="text" name="company_name" placeholder="Veuillez saisir votre nom d'entreprise" required>
        <br/>
        <label for="siret">Company SIRET number:</label>
        <input type="number" name="siret" minlength="14" maxlength="14" placeholder="Veuillez saisir votre SIRET" required>
        <br/>
        <label for="email_company">Adresse e-Mail :</label>
        <input type="email" name="email_company" placeholder="Veuillez saisir votre adresse e-mail" required>
        <br/>
        <label for="password_company">Mot de passe :</label>
        <input type="password" name="password_company" minlength="10" placeholder="Veuillez saisir votre mot de passe" required>
        <br/>
        <input class="submit" type="submit" value="Me connecter" name="Connecter">
    </form>
    <a href="reset_password.php">Mot de passe oublié ?</a>
    </div>
</body>
</html>
