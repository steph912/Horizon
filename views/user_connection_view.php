<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="/horizon/public/css/form.css">
    <link rel="stylesheet" href="/horizon/public/css/header_form.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connection for traveller</title>
</head>

<body>
    <?php require_once __DIR__ . '/header_form.php'; ?>
        <?php if(!empty($success)) : ?>
        <div class="success"> <?= $success ?></div>
        <a class="link-button" href="/horizon/views/user_connection_view.php">Se connecter</a>

        <?php else : ?>  
        <div class="form-connection">
        <h1>Connexion</h1>
        <form action ="/horizon/controllers/user_connection_controller.php" method ="POST">
        <label for="email">Adresse e-Mail :</label>
        <input type="mail" name="email" value="<?= $email ?? '' ?>" placeholder="Veuillez saisir votre adresse e-mail" required>
        <label for ="password">Mot de passe :</label>
        <input type="password" name="password" placeholder="Veuillez saisir votre mot de passe" required>
        <input class="submit" type="submit" value="Me connecter" name="Inscription">    
        <a href="reset_password.php">Mot de passe oublié ?</a>
        <a href="/horizon/views/user_register_view.php">Vous n'avez pas de compte ?</a>
            <?php if (!empty($error)): ?>
                <div class="error"><?= $error ?></div>
        <?php endif ; ?>
    <?php endif ; ?>    
    </form>
        </div>





</body>
</html>