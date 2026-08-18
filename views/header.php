<header>
    <link rel="stylesheet" href="/horizon/public/css/header.css">

    <div class="logo">
        <a href ="/horizon/controllers/home_controller.php"><img src="/horizon/public/images/Horizon_logo_noir.png"></a>
    </div>

    <nav>
        <ul> 
            <li><a href="/horizon/controllers/hotel_find_controller.php">Hôtels</a></li>
            <li><a href="/horizon/controllers/flight_find_controller.php">Vols</a></li>
            <li><a href="/horizon/controllers/activity_find_controller.php">Activités</a></li>
            <li><a href="/horizon/controllers/circuit_controller.php">Circuits</a></li>
       
        <?php if (isset($_SESSION['user'])): ?>
            <li class="has-menu">
            <a>Bonjour <?=$_SESSION['user']['nom']." ". $_SESSION['user']['prenom']?> </a>
            <ul class="menu">
                <li><a href="/horizon/controllers/booking_controller.php">Réservations</a></li>
                <li><a href="/horizon/controllers/log_out_controller.php">Déconnexion</a></li>
            </ul>
            </li>
        <?php else: ?>
            <li><a href="/horizon/index.php" class="login">Se connecter</a></li>
        <?php endif; ?>
        </ul>
    </nav>
</header>
