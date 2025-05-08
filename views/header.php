<header>


    <nav>
    <div class="logo">
    </div>
        <ul> 
            <li><a href="#hotels">Hôtels</a></li>
            <li><a href="#vols">Vols</a></li>
            <li><a href="#activité">Activités</a></li>
            <li><a href="#custom">Créer ton voyage</a></li>
        </ul>
        <?php if (isset($_SESSION['user'])): ?>
            <div class="dropdown">
                <button class="dropbtn">Bonjour <?=$_SESSION['user']['nom'] ?></button>
                <div class="dropdown-content">
                    <a href="google.fr">Profil</a>
                    <a href="#">Réservations</a>
                    <a href="#">Déconnexion</a>
                </div>
            </div>
        <?php else: ?>
            <a href="login.php" class="login-btn">Se connecter</a>
        <?php endif; ?>
    </nav>
</header>
