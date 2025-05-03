<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de connexion particulier</title>
</head>
<style>
        .error {
            color: red;
            margin-top: 10px;
        }
        .success {
            color: red;
            margin-top: 10px;
        }
    </style>
<body>



<?php if(!empty($success)) : ?>
        <div class="success"> <?= $success ?></div>
        <a class="link-button" href="/horizon/views/user_connection_view.php">Se connecter</a>

        <?php else : ?>    
        <h1>Connexion particulier</h1>
        <form action ="/horizon/controllers/inscription.php" method ="POST">
        <label for="prénom">Prénom :</label>
        <input type="text" name="prénom" value="<?= $prenom ?? '' ?>" placeholder="Veuillez saisir votre prénom" required>
        <br/>
        <label for="nom">Nom :</label>
        <input type="text" name="nom" value="<?= $nom ?? ''?>" placeholder="Veuillez saisir votre nom" required>
        <br/>
        <label for="email">Adresse e-Mail :</label>
        <input type="mail" name="email" value="<?= $email ?? '' ?>" placeholder="Veuillez saisir votre adresse e-mail" required>
        <br/>
        <label for ="password">Mot de passe :</label>
        <input type="password" name="password" pattern="(?=.*[A-Z])(?=.*[!@#$%^&*(),.?\&quot:{}|&lt;&gt;])" minlength="10" placeholder="Confirmez votre mot de passe">
        <br/>
        <label for ="confirmpwd">Confirmez votre mot de passe :</label>
        <input type="password" name="confirmpwd" pattern="(?=.*[A-Z])(?=.*[!@#$%^&*(),.?\&quot:{}|&lt;&gt;])" minlength="10" placeholder="Confirmez votre mot de passe">
        <br/>
        <input type="submit" value="M'inscrire" name="Inscription">    
        <a href="reset_password.php">Mot de passe oublié ?</a>
        <a href="/horizon/views/user_register_view.php">Vous n'avez pas de compte ?</a>
 

        <?php if (!empty($error)): ?>
                <div class="error"><?= $error ?></div>
        <?php endif ; ?>
        </form>
    <?php endif ; ?>



</body>
</html>