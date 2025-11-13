<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>TEST GREEN IT</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Page de connexion et inscription à l'espace Scierie du Fargal.">
  <!-- Styles -->
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="connexion.css">
  <link rel="canonical" href="https://www.exemple.com/connexion.php">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha384-..." crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-..." crossorigin="anonymous">
</head>


<body>

 <!-- ======================== 🌿 NAVBAR ======================== -->
  <nav class="navbar" role="navigation" aria-label="Menu principal">
    <div class="nav-logo">
      <img src="images/gifim.webp" alt="Logo de la Scierie du Fargal" loading="eager">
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

  <!--*************** FORMULAIRES ***************-->
  <main class="forms" role="main">
    <ul class="onglets">
      <li class="onglet active"><a href="#login">Connexion</a></li>
      <li class="onglet"><a href="#sinscrire">Inscription</a></li>
    </ul>

    <!-- Connexion -->
    <form action="controleur/traitementFormConnexion.php" method="POST" id="login" novalidate>
      <h1>Connexion</h1>
     <span class="err" aria-live="polite">
        <?php
          if (isset($_SESSION['errCnx'])) { echo htmlspecialchars($_SESSION['errCnx'], ENT_QUOTES, 'UTF-8'); $_SESSION['errCnx'] = ""; }
          if (isset($_SESSION['creationOk'])) { echo htmlspecialchars($_SESSION['creationOk'], ENT_QUOTES, 'UTF-8'); $_SESSION['creationOk'] = ""; }
          if (isset($_SESSION['creationNok'])) { echo htmlspecialchars($_SESSION['creationNok'], ENT_QUOTES, 'UTF-8'); $_SESSION['creationNok'] = ""; }
        ?>
    </span>

      <div class="input-field">
        <label for="idUtil">Identifiant</label>
        <input type="text" name="idUtil" id="idUtil" placeholder="Nom d'utilisateur" required aria-required="true" aria-label="Nom d'utilisateur">

        <label for="mdpUtil">Mot de passe</label> 
        <input type="password" name="mdpUtil" id="mdpUtil" placeholder="Mot de passe" required aria-required="true" aria-label="Mot de passe">

        <input type="submit" value="Se connecter" class="button">
      </div>
    </form>

    <!-- Inscription -->
    <form action="controleur/traitementFormInscription.php" id="sinscrire" method="POST" novalidate style="display:none;">
      <h1>Inscription</h1>
      <span class="err" aria-live="polite">
        <?php
          if (isset($_SESSION['errMdp'])) { echo htmlspecialchars($_SESSION['errMdp'], ENT_QUOTES, 'UTF-8'); $_SESSION['errMdp'] = ""; }
          if (isset($_SESSION['errId'])) { echo htmlspecialchars($_SESSION['errId'], ENT_QUOTES, 'UTF-8'); $_SESSION['errId'] = ""; }
        ?>
      </span>

      <div class="input-field">
        <label for="idUtilCreation">Identifiant</label>
        <input type="text" name="idUtilCreation" id="idUtilCreation" placeholder="Choisir un nom d'utilisateur" required aria-required="true" aria-label="Identifiant">

        <label for="pwdCreation">Mot de passe</label> 
        <input type="password" name="pwdCreation" id="pwdCreation" placeholder="Mot de passe" required aria-required="true" aria-label="Mot de passe">

        <label for="pwdBis">Confirmer le mot de passe</label> 
        <input type="password" name="pwdBis" id="pwdBis" placeholder="Répéter le mot de passe" required aria-required="true" aria-label="Confirmation du mot de passe">

        <input type="submit" value="S'inscrire" class="button">
      </div>
    </form>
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


  <!--*************** SCRIPTS ***************-->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script>
    $(function(){
      $('.menu').click(function(){ $('ul').toggleClass('active'); });
      $('.onglet a').on('click', function(e){
        e.preventDefault();
        $('.onglet').removeClass('active');
        $(this).parent().addClass('active');
        $('.forms > form').hide();
        $($(this).attr('href')).fadeIn(333);
      });
    });
  </script>
</body>
</html>
