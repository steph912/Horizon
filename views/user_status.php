<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="./public/css/header.css">
    <link rel="stylesheet" href="./public/css/footer.css">
    <link rel="stylesheet" href="./public/css/user_status.css">
    <meta charset="UTF-8">
    <title>status de l'utilisateur</title>
</head>
<body>
    <?php require_once __DIR__.'/header.php'; ?>
    <h1>Vous êtes :</h1>
    <form method="POST" action="">
        <button class="button" name="type" value="user">Particulier</button>
        <button class="button" name="type" value="entreprise">Entreprise</button>
        <!-- <button class="button" name="type" value="admin">Administrateur</button> -->
    </form>
    <?php require_once __DIR__.'/footer.php'; ?>
</body>
</html>
