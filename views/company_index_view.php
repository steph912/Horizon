<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Espace Entreprise - Horizon</title>
  <link rel="stylesheet" href="/horizon/public/css/company_home.css">
  <link rel="stylesheet" href="/horizon/public/css/header.css">
  <link rel="stylesheet" href="/horizon/public/css/footer.css">
</head>
<body>
  <?php require_once __DIR__ . '/company_header.php'; ?>
  <section class="accueil-section">
    <div class="bg-container">
      <img src="/horizon/public/images/Horizon_company_accueil_part1_img.jpeg" alt="fond gauche" class="bg-part">
      <img src="/horizon/public/images/Horizon_company_accueil_part2_img.jpeg" alt="fond centre" class="bg-part">
      <img src="/horizon/public/images/Horizon_company_accueil_part3_img.jpeg" alt="fond droite" class="bg-part">
    </div>

    <div class="accueil-content">
      <div class="accueil-logo-container">
        <img src="/horizon/public/images/Horizon_logo_noir.png" alt="Logo Horizon" class="accueil-logo">
      </div>
      <h1 class="accueil-title">Bienvenue dans votre espace entreprise</h1>
      <p class="accueil-subtitle">Proposez des offres uniques pour séduire les voyageurs en quête de nouvelles aventures.</p>
    </div>
  </section>
  
  <section class="info-cards-section">
    <h2>Pourquoi ajouter vos offres ici ?</h2>
    <div class="info-cards-container">
      <div class="info-card">
        <h3>Gagnez en visibilité</h3>
        <p>Vos offres apparaissent dans les suggestions visibles par des centaines de voyageurs.</p>
      </div>
      <div class="info-card">
        <h3>Créez des expériences</h3>
        <p>Hôtel, vol, activité... composez les vacances parfaites pour attirer les bons clients.</p>
      </div>
      <div class="info-card">
        <h3>Boostez votre business</h3>
        <p>Augmentez vos réservations grâce à une plateforme intuitive et attractive.</p>
      </div>
    </div>
  </section>

  <section class="animation-section">
    <div class="animation-text">
      <h2>Votre offre, leur aventure !</h2>
      <p>Glissez une offre, regardez-la rejoindre le rêve d’un voyageur.</p>
    </div>
    <div class="offer-animation">
      <div class="offer-card">Votre offre ✈️</div>
      <div class="arrow">➡️</div>
      <div class="dream-bubble">Rêve de voyage 🌍</div>
    </div>
  </section>

  <section class="map-section">
    <div class="map-container">
      <div class="map-info">
        <h2>Horizon Ivry-sur-Seine</h2>
        <p>21 Rue Gustave Eiffel, 94200 Ivry-sur-Seine</p>
        <p><strong>Tél :</strong> 07 69 97 43 94</p>
        <p><strong>Horaires :</strong><br>Lundi à Vendredi : 09:00 - 18:00<br>Week-end : Fermé</p>
      </div>
      <div class="map-frame">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d5254.585826803706!2d2.3758578759589652!3d48.81447240379677!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e673cccf5cb859%3A0x10ff8b28c767ad3f!2sESIEA!5e0!3m2!1sfr!2sfr!4v1746444741260!5m2!1sfr!2sfr"
          width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>
  </section>

  <?php require_once __DIR__ . '/footer.php'; ?>
</body>
</html>