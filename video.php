<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>TRUC</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Page vidéo de démonstration - Scierie du Fargal">

  <!-- CSS principal -->
  <link rel="stylesheet" href="style.css">

  <!-- FontAwesome (avec intégrité et crossorigin) -->
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"
        integrity="sha384-iN1j+zFhZpXcYk6Zkz7+fQkQ4Zkz7+fQkQ4Zkz7+fQkQ4Zkz7+fQkQ4Z"
        crossorigin="anonymous">

  <!-- Bootstrap (avec intégrité et crossorigin) -->
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
        integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N"
        crossorigin="anonymous">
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

  <!-- ======================== 🌿 VIDÉO ======================== -->
  <main role="main" aria-label="Vidéo de démonstration de la Scierie du Fargal">
    <div style="text-align: center;">
      <!-- Lazy loading de l’iframe YouTube -->
      <iframe 
        width="500" 
        height="281" 
        src="https://www.youtube.com/embed/dbHXPnhCicI?mute=1" 
        title="YouTube video player" 
        loading="lazy"
        allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
        allowfullscreen
        referrerpolicy="strict-origin-when-cross-origin">
      </iframe>
    </div>
  </main>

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

  <!-- ======================== 🌿 SCRIPT NAVBAR ======================== -->
  <script defer>
    document.addEventListener('DOMContentLoaded', function(){
    const toggleBtn = document.querySelector('.toggle');
    const navLinks = document.querySelector('.nav-links');
    if(toggleBtn && navLinks){
      toggleBtn.addEventListener('click', function(){
        navLinks.classList.toggle('active');
        const expanded = toggleBtn.getAttribute('aria-expanded') === 'true';
        toggleBtn.setAttribute('aria-expanded', !expanded);
      });
    }
  });
</script>
</body>
</html>