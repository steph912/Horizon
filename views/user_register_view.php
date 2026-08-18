<!DOCTYPE html>
<html lang="fr">

<head>
    <link rel="stylesheet" href="/horizon/public/css/form.css">
    <link rel="stylesheet" href="/horizon/public/css/header-form.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription particulier</title>
</head>

<body>
    <?php require_once __DIR__ . '/header_form.php'; ?>

    <div class="form-register">
        <h1>Inscription</h1>

        <?php if (!empty($success)): ?>
            <div class="success"> <?= $success ?></div>
            <a class="link-button" href="/horizon/views/user_connection_view.php">Se connecter</a>

        <?php else: ?>
            <form action="/horizon/controllers/user_register_controller.php" method="POST">
                <label for="prénom">Prénom </label>
                <input type="text" name="prénom" value="<?= $prenom ?? '' ?>" placeholder="Veuillez saisir votre prénom" required/>
                <label for="nom">Nom </label>
                <input type="text" name="nom" value="<?= $nom ?? '' ?>" placeholder="Veuillez saisir votre nom" required/>
                <label for="email">Adresse e-Mail </label>
                <input type="email" name="email" value="<?= $email ?? '' ?>" placeholder="Veuillez saisir votre adresse e-mail" required/>
                <label for="password">Mot de passe </label>
                <input type="password" name="password" pattern="(?=.*[A-Z])(?=.*[!@#$%^&*(),.?&quot:{}|&lt;&gt;])"  minlength="10" placeholder="Saissisez votre mot de passe"/>
                <label for="confirmpwd">Confirmez votre mot de passe </label>
                <input type="password" name="confirmpwd" pattern="(?=.*[A-Z])(?=.*[!@#$%^&*(),.?&quot:{}|&lt;&gt;])" title="Le mot de passe doit contenir au moins une majuscule, un caractère spécial et avoir 8 caractères minimum" minlength="10" placeholder="Confirmez votre mot de passe"/>
                <input class="submit" type="submit" value="M'inscrire" name="Inscription">

                <?php if (!empty($error)): ?>
                    <div class="error"><?= $error ?></div>
                <?php endif; ?>
            </form>
        <?php endif; ?>

    </div>

</body>

</html>