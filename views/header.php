<header>

    <div class="logo">
    </div>

    <nav>

        <ul> 
            <li><a href="./hotel_find_controller.php">Hôtels</a></li>
            <li><a href="./flight_find_controller.php">Vols</a></li>
            <li><a href="#activité">Activités</a></li>
            <li><a href="./circuit_controller.php">Circuits</a></li>
            <li><a href="#custom">Créer ton voyage</a></li>
       
        <?php if (isset($_SESSION['user'])): ?>
            <li class="has-menu">
                <a>Bonjour <?=$_SESSION['user']['nom']." ". $_SESSION['user']['prenom']?> </a>
                    <ul class="menu">
                        <li><a href="../controllers/booking_controller.php">Réservations</a></li>
                        <li><a href="./log_out_controller.php">Déconnexion</a></li>
                    </ul>
            </li>
        <?php else: ?>
            <a href="../index.php" class="login">Se connecter</a>
        <?php endif; ?>
        </ul>
    </nav>
</header>
