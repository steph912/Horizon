

<!DOCTYPE html>
<hp lang="fr">
<head>
  <meta charset="UTF-8">
  <title>ERROR</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <?php if(empty($_GET)){ ?>
  <h1>Oups!</h1>
  <p>une erreur sest produite . si lerreur persiste contactez le service client ou ressayez ,merci. </p>
  <a class="button" href="/horizon/index.php">Retour à l'accueil</a>
  <?php } 
  
  elseif(!empty($_GET)) {?>

<h1><?php echo $_GET['error'] ?></h1>
<p>Votre commande n'a pas été prise en compte , et vous n'avez pas ete debité.</p>
<a class="button" href="/horizon/index.php">Retour à l'accueil</a>
  <?php 
  }?>

</body>
</html>
