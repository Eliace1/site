<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Contactez la Scierie du Fargal à Montbazens. Téléphone, email et adresse disponibles ici.">
  <title>Contact | Scierie du Philosophe</title>

  <!-- Font Awesome & Bootstrap -->
  <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"
    integrity="sha512-SfZ6R2+XqWvPfA4ZqfG6OE6AItud/E3P3XcPBL8yH3rhGLV3yVv0XlEn3JwEo7YZbXplFjxyB4l7xZQO9Fh1/A=="
    crossorigin="anonymous" referrerpolicy="no-referrer">
  <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
    integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N"
    crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


  <!-- Ton style -->
  <link rel="stylesheet" href="style1.css">
</head>

<body>

  <!-- ======================== 🌿 NAVBAR ======================== -->
  <nav class="navbar" role="navigation" aria-label="Menu principal">
    <div class="nav-logo">
      <img src="images/scierie.gif" alt="Logo de la Scierie du Fargal" loading="eager">
    </div>

    <button class="toggle" aria-label="Ouvrir le menu">
      <i class="fa fa-bars"></i>
    </button>

    <ul class="nav-links">
      <li class="nav-item"><a href="index.php">ACCUEIL</a></li>
      <li class="nav-item"><a href="produits.php">LES PRODUITS</a></li>
      <li class="nav-item"><a href="video.php">VIDÉO</a></li>
      <li class="nav-item"><a href="contact.php" aria-current="page">CONTACT</a></li>

      <?php 
        if (isset($_SESSION['id'])) {	
          echo "<li class='nav-item'><a href='administration.php'>ADMINISTRATION</a></li>";
          echo "<li class='nav-item'><a href='deconnexion.php'>DÉCONNEXION</a></li>";
        } else {
          echo "<li class='nav-item'><a href='connexion.php'>CONNEXION</a></li>";
        }
      ?>
    </ul>
  </nav>
<section>
  <div class="contactContainer">
  <div class="rightContainer">
    
    <div class="contact-item email">
      <h2>Email</h2>
      <p><a href="mailto:scierie.gineste@wanadoo.fr">scierie.gineste@wanadoo.fr</a></p>
    </div>

    <div class="contact-item telephone">
      <h2>Téléphone</h2>
      <p><a href="tel:+33970355409">+33 9 70 35 54 09</a></p>
    </div>

    <div class="contact-item adresse">
      <h2>Adresse</h2>
      <address>
        Route de Rodez<br>
        12220 MONTBAZENS
      </address>
    </div>

    <div class="contact-item reseauxSociaux">
      <h2>Nous suivre</h2>
      <a href="https://www.facebook.com/Scierie-du-Fargal-613509152159633/" target="_blank" rel="noopener noreferrer">
        <img src="images/facebook.webp" alt="Logo Facebook" width="32" height="32" loading="lazy">
      </a>
    </div>

  </div>
</div>

</section>


  <!-- ======================== 🌿 FOOTER ======================== -->
  <footer id="footer">
    <div class="footer-container">
      <p>© Projet 3iL — Scierie du Philosophe</p>
      <ul class="footer-social">
        <li><a href="https://facebook.com/Scierie-du-Fargal-613509152159633" target="_blank" rel="noopener noreferrer" aria-label="Page Facebook">
          <img src="images/facebook.webp" alt="Logo Facebook" width="28" height="28" loading="lazy"></a>
        </li>
      </ul>
      <p>Site vitrine de démonstration</p>
    </div>
  </footer>

  <!-- ======================== 🌿 SCRIPT ======================== -->
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const toggle = document.querySelector(".toggle");
      const navLinks = document.querySelector(".nav-links");
      const icon = toggle.querySelector("i");

      toggle.addEventListener("click", () => {
        navLinks.classList.toggle("active");
        icon.classList.toggle("fa-bars");
        icon.classList.toggle("fa-times");
      });

      window.addEventListener("resize", () => {
        if (window.innerWidth > 1000) {
          navLinks.classList.remove("active");
          icon.classList.add("fa-bars");
          icon.classList.remove("fa-times");
        }
      });
    });
  </script>

</body>
</html>
