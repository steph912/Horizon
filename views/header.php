<header>
    <link rel="stylesheet" href="../public/css/header.css">

    <div class="logo">
        <a href ="../controllers/home_controller.php"><img src="../public/images/Horizon_logo_noir.png"></a>
    </div>

    <nav>
        <ul class="nav-links"> 
        <li><a href="./hotel_find_controller.php">Hôtels</a></li>
        <li><a href="./flight_find_controller.php">Vols</a></li>
        <li><a href="#activité">Activités</a></li>
        <li><a href="./circuit_controller.php">Circuits</a></li>

        <ul> 
            <li><a href="./hotel_find_controller.php">Hôtels</a></li>
            <li><a href="./flight_find_controller.php">Vols</a></li>
            <li><a href="./activity_find_controller.php">Activités</a></li>
            <li><a href="./circuit_controller.php">Circuits</a></li>
       
        <?php if (isset($_SESSION['user'])): ?>
            <li class="has-menu">
            <a>Bonjour <?=$_SESSION['user']['nom']." ". $_SESSION['user']['prenom']?> </a>
            <ul class="menu">
                <li><a href="../controllers/booking_controller.php">Réservations</a></li>
                <li><a href="./log_out_controller.php">Déconnexion</a></li>
            </ul>
            </li>
        <?php else: ?>
            <li><a href="../index.php" class="login">Se connecter</a></li>
        <?php endif; ?>
        </ul>
    </nav>
</header>
