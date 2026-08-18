<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Horizon accueil</title>
  <link rel="stylesheet" href="/horizon/public/css/home.css">
  <link rel="stylesheet" href="/horizon/public/css/header.css">
  <link rel="stylesheet" href="/horizon/public/css/footer.css">
</head>

<body>
  <?php require_once __DIR__ . '/header.php'; ?>

  <section class="accueil-section">
    <div class="bg-container">
      <img src="/horizon/public/images/Horizon_accueil_part1_img.png" alt="fond gauche" class="bg-part">
      <img src="/horizon/public/images/Horizon_accueil_part2_img.png" alt="fond centre" class="bg-part">
      <img src="/horizon/public/images/Horizon_accueil_part3_img.png" alt="fond droite" class="bg-part">
    </div>

    <div class="accueil-wrapper">
      <div class="accueil-logo-container">
        <img src="/horizon/public/images/Horizon_logo_blanc.png" alt="Logo Horizon" class="accueil-logo">
      </div>

      <div class="accueil-content">
        <p>On vous emmène où vous le voulez, vraiment</p>
        <div class="accueil-buttons">
          <a href="#" id="discover-btn">Découvrez-nous</a>
          <a href="#" id="features-btn">Partez avec nous</a>
        </div>
      </div>
    </div>
  </section>

  <section class="info-trip-section" id="info-section">
    <h2>Concrètement, que se passe-t-il pendant un voyage Horizon ?</h2>
    <div class="info-trip-cards">
      <div class="info-card">
        <h3><span>QUOI ?</span><br>Tout ce dont tu as besoin</h3>
        <p>Tu peux réserver un simple vol, une activité précise, ou bien combiner hôtel, excursions, transferts… tout
          est personnalisable. Et si tu préfères tout avoir sans te prendre la tête, Horizon te propose aussi des
          circuits tout inclus, organisés par nos experts</p>
        <div class="image-wrapper">
          <img src="/horizon/public/images/trip1.jpg" alt="Communauté">
        </div>
      </div>
      <div class="info-card">
        <h3><span>COMMENT ?</span><br>C’est toi qui décides</h3>
        <p>Ou explore nos circuits clé en main, pensés pour différents profils de voyageurs. Tu réserves en quelques
          clics et tu n’as plus qu’à faire ta valise. Dans tous les cas, tu restes maître de ton voyage.</p>
        <div class="image-wrapper">
          <img src="/horizon/public/images/trip2.jpg" alt="Voyages infinis">
        </div>
      </div>
      <div class="info-card">
        <h3><span>POURQUOI ?</span><br>Un voyage à ton image</h3>
        <p>Tu mérites plus qu’un simple billet d’avion. Avec Horizon, tu choisis un voyage qui correspond à tes envies,
          ton rythme et ton style.</p>
        <div class="image-wrapper">
          <img src="/horizon/public/images/trip3.jpg" alt="Flexibilité">
        </div>
      </div>
    </div>
  </section>


<section class="image-flip-section" id="features-section">
  <h2>Que pouvez-vous faire avec Horizon&nbsp;?</h2>
  <div class="image-flip-grid">

    <div class="image-flip-card">
      <div class="card-face front" style="background-image: url('../public/images/hotel_flip_card.jpeg')">
        <div class="overlay">
          <h3>Réserver un hôtel</h3>
          <p>Choisissez parmi des hébergements adaptés à vos envies.</p>
          <div class="arrow">➤</div>
        </div>
      </div>
      <div class="card-face back">
        <div class="flip-content">
          <h4>Réserver un hôtel</h4>
          <ul>
            <li>Filtres par emplacement et prix</li>
            <li>Photos, avis et descriptions claires</li>
          </ul>
          <p class="flip-summary">Trouvez l’hébergement qui vous correspond en quelques clics.</p>
        </div>
      </div>
    </div>

    <div class="image-flip-card">
      <div class="card-face front" style="background-image: url('../public/images/flight_flip_card.jpg')">
        <div class="overlay">
          <h3>Réserver un vol</h3>
          <p>Comparez, choisissez et partez en quelques clics.</p>
          <div class="arrow">➤</div>
        </div>
      </div>
      <div class="card-face back">
        <div class="flip-content">
          <h4>Réserver un vol</h4>
          <ul>
            <li>Comparez les compagnies, horaires et prix</li>
            <li>Réservation rapide avec confirmation immédiate</li>
          </ul>
          <p class="flip-summary">Trouvez le meilleur vol pour votre voyage en toute simplicité.</p>
        </div>
      </div>
    </div>

    <div class="image-flip-card">
      <div class="card-face front" style="background-image: url('../public/images/activity_flip_card.jpg')">
        <div class="overlay">
          <h3>Activités sur place</h3>
          <p>Ajoutez des excursions ou des expériences locales.</p>
          <div class="arrow">➤</div>
        </div>
      </div>
      <div class="card-face back">
        <div class="flip-content">
          <h4>Profitez d'activités variées</h4>
          <ul>
            <li>Activités gratuites et payantes selon vos envies</li>
            <li>Culture, nature, sport, gastronomie et plus</li>
            <li>Réservables en ligne ou sur place</li>
          </ul>
          <p class="flip-summary">Rendez votre séjour plus riche et plus vivant.</p>
        </div>
      </div>
    </div>

    <div class="image-flip-card">
      <div class="card-face front" style="background-image: url('../public/images/circuit_flip_card.webp')">
        <div class="overlay">
          <h3>Réserver un circuit</h3>
          <p>Un voyage complet : vol, hôtel, activités inclus.</p>
          <div class="arrow">➤</div>
        </div>
      </div>
      <div class="card-face back">
        <div class="flip-content">
          <h4>Construire un circuit</h4>
          <ul>
            <li>Choisissez une ou plusieurs destinations ou laissez-vous guider</li>
            <li>On regroupe vols, hébergements et activités</li>
            <li>Une offre claire, personnalisée et sans stress</li>
          </ul>
          <p class="flip-summary">Voyager devient simple, fluide et totalement à votre image.</p>
        </div>
      </div>
    </div>

  </div>
</section>


  <section class="testimonials-section">
    <div class="blur-overlay"></div>
    <div class="coming-soon-banner">Fonctionnalité à venir</div>
    <h2>Nos Offres</h2>
    <p class="testimonials-subtitle">Les mieux notés chez nous</p>
    <div class="testimonials-grid">
      <div class="commentary-box">
        <p class="testimonial-text">“Yoopieeeeee”</p>
        <div class="testimonial-author">
          <img src="/horizon/public/images/user1.jpg" alt="user1">
          <div>
            <strong>Angeline Nguyen</strong>
            <p>Description</p>
          </div>
        </div>
      </div>

      <div class="commentary-box">
        <p class="testimonial-text">“MORDEKAISERRRRRRRRRRRRRR!!!!!!”</p>
        <div class="testimonial-author">
          <img src="/horizon/public/images/user2.jpg" alt="user2">
          <div>
            <strong>Dung Bui</strong>
            <p>Description</p>
          </div>
        </div>
      </div>

      <div class="commentary-box">
        <p class="testimonial-text">“Rurawwwrrrr”</p>
        <div class="testimonial-author">
          <img src="/horizon/public/images/user3.jpg" alt="user3">
          <div>
            <strong>Stéphane An</strong>
            <p>Description</p>
          </div>
        </div>
      </div>

      <div class="commentary-box">
        <p class="testimonial-text">“C'est réel ça”</p>
        <div class="testimonial-author">
          <img src="/horizon/public/images/user4.jpg" alt="user4">
          <div>
            <strong>Eriquee</strong>
            <p>Description</p>
          </div>
        </div>
      </div>

      <div class="commentary-box">
        <p class="testimonial-text">“Que la Force soit avec vous!”</p>
        <div class="testimonial-author">
          <img src="/horizon/public/images/user5.jpg" alt="user5">
          <div>
            <strong>Quentilien</strong>
            <p>Description</p>
          </div>
        </div>
      </div>

      <div class="commentary-box">
        <p class="testimonial-text">“Well Well Well”</p>
        <div class="testimonial-author">
          <img src="/horizon/public/images/user6.jpg" alt="user6">
          <div>
            <strong>Jennifer Lawrence</strong>
            <p>Description</p>
          </div>
        </div>
      </div>

      <div class="commentary-box">
        <p class="testimonial-text">“Quoiquoube”</p>
        <div class="testimonial-author">
          <img src="/horizon/public/images/user6.jpg" alt="user6">
          <div>
            <strong>Eric</strong>
            <p>Description</p>
          </div>
        </div>
      </div>

      <div class="commentary-box">
        <p class="testimonial-text">“La best team”</p>
        <div class="testimonial-author">
          <img src="/horizon/public/images/user6.jpg" alt="user6">
          <div>
            <strong>Bertrandezzzz</strong>
            <p>Description</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="map-section">
    <div class="map-container">
      <div class="map-info">
        <h2>Horizon Ivry-sur-Seine</h2>
        <p>21 Rue Gustave Eiffel, 94200 Ivry-sur-Seine</p>
        <p><strong>Tel :</strong> 07 69 97 43 94</p>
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

<script src="/horizon/public/js/home.js"></script>
</body>
</html>