<header>
    <div class="logo">
        <a href ="/horizon/controllers/company_index_controller.php"><img src="/horizon/public/images/Horizon_logo_noir.png"></a>
    </div>

    <nav>
        <ul>
            <li><a href="/horizon/controllers/company_add_offer_controller.php">Ajouter offres</a></li>
            <li><a href="#status">Status des offres</a></li>
            <li><a href="#reservations">Réservations</a></li>

            <?php if (isset($_SESSION['company_name'])): ?>
                <li class="has-menu">
                    <a href="#" aria-haspopup="true" aria-expanded="false">
                        Bonjour <?= htmlspecialchars($_SESSION['company_name']) ?> ▼
                    </a>
                    <ul class="menu" role="menu" aria-label="Menu utilisateur">
                        <li role="none"><a role="menuitem" href="/horizon/controllers/company_log_out_controller.php">Déconnexion</a></li>
                    </ul>
                </li>
            <?php else: ?>
                <li><a href="/horizon/controllers/index.php" class="login">Se connecter</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
