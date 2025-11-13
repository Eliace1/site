<?php
session_start();
header("Strict-Transport-Security: max-age=31536000; includeSubDomains; preload");
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data: https://cdnjs.cloudflare.com; font-src 'self' https://cdnjs.cloudflare.com; connect-src 'self'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'");
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("Cross-Origin-Opener-Policy: same-origin");
header("Cross-Origin-Embedder-Policy: require-corp");
header("Referrer-Policy: strict-origin-when-cross-origin");
header("Permissions-Policy: geolocation=(), microphone=(), camera=(), payment=(), usb=(), magnetometer=(), gyroscope=(), accelerometer=()");
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description" content="Bois premium français - Scierie du Fargal">
    <meta name="theme-color" content="#0d7a5f">
    <meta http-equiv="Permissions-Policy" content="accelerometer=(), geolocation=(), gyroscope=(), magnetometer=(), microphone=(), payment=(), usb=()">
    <title>Scierie du Fargal</title>

    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
    <link rel="preload" href="images/img1.webp" as="image" type="image/webp" importance="high" fetchpriority="high">
    <link rel="preload" href="data.xml" as="fetch" crossorigin>
    <link rel="preload" href="style.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="style.css">
    </noscript>
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    </noscript>
    <link rel="stylesheet" href="content/print.css" media="print">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box
        }

        html {
            scroll-behavior: smooth
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: #fafafa;
            color: #1a1a1a;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", sans-serif;
            line-height: 1.6
        }

        nav {
            width: 100%;
            background: linear-gradient(135deg, #0d7a5f 0%, #1a9d7f 100%);
            padding: 0;
            box-shadow: 0 8px 32px rgba(13, 122, 95, .15);
            position: sticky;
            top: 0;
            z-index: 1000
        }

        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 24px;
            max-width: 1400px;
            margin: 0 auto;
            width: 100%
        }

        .navbar img {
            height: 60px;
            width: auto
        }

        .toggle {
            display: none;
            list-style: none
        }

        .toggle-item {
            cursor: pointer
        }

        .menu {
            font-size: 24px;
            color: #fff
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 24px;
            align-items: center
        }

        .nav-item a {
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 8px;
            transition: all .3s cubic-bezier(.4, 0, .2, 1);
            position: relative;
            font-size: 14px;
            letter-spacing: .5px
        }

        .nav-item a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: #fff;
            transition: width .3s ease
        }

        .nav-item a:hover {
            background: rgba(255, 255, 255, .15)
        }

        .nav-item a:hover::after {
            width: 100%
        }

        .nav-item a:focus-visible {
            outline: 2px solid #2fbf9f;
            outline-offset: 2px
        }

        #slider {
            position: relative;
            width: 100%;
            height: 600px;
            aspect-ratio: auto 600/500;
            background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 100%);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .2)
        }

        .slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            transition: opacity .8s cubic-bezier(.4, 0, .2, 1)
        }

        .slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block
        }

        .slide.active {
            opacity: 1;
            z-index: 2
        }

        .slide p {
            display: none
        }

        #carouselPoint {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 12px;
            z-index: 10
        }

        #carouselPoint span {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .4);
            border: 2px solid rgba(255, 255, 255, .6);
            cursor: pointer;
            transition: all .3s cubic-bezier(.4, 0, .2, 1);
            backdrop-filter: blur(10px)
        }

        #carouselPoint span:hover {
            background: rgba(255, 255, 255, .7);
            transform: scale(1.2)
        }

        #carouselPoint span.active {
            background: #2fbf9f;
            border-color: #fff;
            width: 32px;
            border-radius: 6px;
            box-shadow: 0 0 15px rgba(47, 191, 159, .5)
        }

        .Descriptif {
            position: absolute;
            bottom: 100px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, rgba(13, 122, 95, .95) 0%, rgba(26, 157, 127, .95) 100%);
            color: #fff;
            padding: 20px 40px;
            border-radius: 12px;
            text-align: center;
            max-width: 600px;
            z-index: 5;
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 40px rgba(0, 0, 0, .3);
            animation: slideUp .8s ease-out
        }

        .texteDescriptif {
            font-size: 1.3rem;
            font-weight: 700;
            letter-spacing: .5px;
            line-height: 1.4
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateX(-50%) translateY(30px)
            }

            to {
                opacity: 1;
                transform: translateX(-50%) translateY(0)
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }

        main {
            flex-grow: 1;
            width: 100%;
            padding: 40px 20px;
            max-width: 1400px;
            margin: 0 auto
        }

        #slider-section {
            width: 100%;
            margin-bottom: 60px
        }

        .about-section {
            width: 100%;
            margin-bottom: 60px
        }

        .section-title {
            font-size: 2.5rem;
            color: #053d2c;
            margin-bottom: 30px;
            text-align: center;
            font-weight: 700;
            letter-spacing: -1px
        }

        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: center
        }

        .about-text h3 {
            font-size: 1.5rem;
            color: #053d2c;
            margin-bottom: 15px;
            font-weight: 600
        }

        .about-text p {
            font-size: 1.05rem;
            margin-bottom: 20px;
            line-height: 1.8;
            color: #222
        }

        .about-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 30px
        }

        .stat-card {
            background: linear-gradient(135deg, #05533e 0%, #0d7a5f 100%);
            padding: 20px;
            border-radius: 12px;
            color: #fff;
            text-align: center;
            box-shadow: 0 4px 15px rgba(13, 122, 95, .2);
            font-weight: 600
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            display: block;
            margin-bottom: 5px
        }

        .stat-label {
            font-size: .95rem;
            opacity: 1;
            color: #fff
        }

        .about-image {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, .1);
            aspect-ratio: 5/4
        }

        .about-image img {
            width: 100%;
            height: auto;
            display: block;
            border-radius: 12px
        }

        .timeline {
            width: 100%;
            margin: 60px 0
        }

        .timeline-item {
            display: grid;
            grid-template-columns: 120px 1fr;
            gap: 30px;
            margin-bottom: 40px;
            opacity: 0;
            animation: fadeInUp .6s ease-out forwards
        }

        .timeline-item:nth-child(1) {
            animation-delay: .1s
        }

        .timeline-item:nth-child(2) {
            animation-delay: .2s
        }

        .timeline-item:nth-child(3) {
            animation-delay: .3s
        }

        .timeline-item:nth-child(4) {
            animation-delay: .4s
        }

        .timeline-item:nth-child(5) {
            animation-delay: .5s
        }

        .timeline-item:nth-child(6) {
            animation-delay: .6s
        }

        .timeline-year {
            font-size: 1.8rem;
            font-weight: 700;
            color: #053d2c;
            background: #fff;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #2fbf9f;
            text-align: center;
            box-shadow: 0 2px 8px rgba(13, 122, 95, .1)
        }

        .timeline-content {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
            border-left: 4px solid #053d2c
        }

        .timeline-content h3 {
            font-size: 1.3rem;
            color: #053d2c;
            margin-bottom: 10px;
            font-weight: 600
        }

        .timeline-content p {
            color: #222;
            line-height: 1.8;
            font-size: 1rem
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 60px
        }

        .value-card {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, .08);
            transition: all .3s cubic-bezier(.4, 0, .2, 1);
            border-top: 4px solid #2fbf9f
        }

        .value-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(5, 61, 44, .4)
        }

        .value-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: #053d2c
        }

        .value-card h4 {
            color: #053d2c;
            font-size: 1.1rem;
            margin-bottom: 10px;
            font-weight: 600
        }

        .value-card p {
            font-size: .95rem;
            color: #333;
            line-height: 1.6
        }

        #footer {
            background: linear-gradient(135deg, #0d5943 0%, #0a3d31 100%);
            padding: 30px 20px;
            text-align: center;
            margin-top: auto;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, .1)
        }

        .footer-links {
            list-style: none;
            display: flex;
            gap: 20px;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap
        }

        .footer-links a {
            color: #fff;
            text-decoration: none;
            transition: all .3s;
            font-weight: 700
        }

        .footer-links a:hover {
            color: #aee5d6;
            transform: translateY(-2px)
        }

        .footer-links a:focus-visible {
            outline: 2px solid #fff;
            outline-offset: 2px
        }

        .footer-links img {
            height: 24px;
            width: auto
        }

        .footer-item {
            color: #fff;
            font-size: 14px
        }

        @media(max-width:768px) {
            .section-title {
                font-size: 1.8rem
            }

            .about-grid {
                grid-template-columns: 1fr;
                gap: 20px
            }

            .about-stats {
                grid-template-columns: 1fr
            }

            .value-card {
                font-size: .9rem
            }

            .timeline-item {
                grid-template-columns: 80px 1fr;
                gap: 15px
            }

            .timeline-year {
                font-size: 1.2rem;
                padding: 10px
            }

            .timeline-content {
                padding: 15px
            }

            .timeline-content h3 {
                font-size: 1.1rem
            }

            .values-grid {
                grid-template-columns: repeat(2, 1fr)
            }
        }

        @media(max-width:480px) {
            #slider {
                height: 400px
            }

            .navbar {
                padding: 12px 16px
            }

            .nav-links {
                gap: 12px;
                font-size: 12px
            }

            .nav-item a {
                padding: 6px 10px
            }

            .Descriptif {
                bottom: 60px;
                padding: 15px 25px;
                max-width: 90%
            }

            .texteDescriptif {
                font-size: 1rem
            }

            .toggle {
                display: flex;
                cursor: pointer
            }

            .nav-links {
                position: absolute;
                top: 60px;
                left: 0;
                width: 100%;
                background: #0d5943;
                flex-direction: column;
                gap: 0;
                max-height: 0;
                overflow: hidden;
                transition: max-height .3s ease
            }

            .nav-links.active {
                max-height: 300px
            }

            .nav-item {
                width: 100%
            }

            .nav-item a {
                display: block;
                padding: 12px 20px;
                border-radius: 0
            }

            .values-grid {
                grid-template-columns: 1fr
            }
        }

        @font-face {
            font-family: FontAwesome;
            src: url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/fonts/fontawesome-webfont.woff2') format('woff2');
            font-display: swap
        }
    </style>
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
    <main>
        <h1 style="display:none">Scierie du Fargal - Bois Premium Français</h1>
        <section id="slider-section">
            <div id="slider">
                <div id="carouselPoint"></div>
                <div class="Descriptif">
                    <p class="texteDescriptif"></p>
                </div>
            </div>
        </section>
        <section class="about-section">
            <h2 class="section-title">Notre Histoire</h2>
            <div class="about-grid">
                <div class="about-text">
                    <h3>Scierie du Fargal</h3>
                    <p>Depuis plus de 50 ans, la Scierie du Fargal perpétue une tradition d'excellence dans le travail du bois français. Fondée en 1973, notre scierie s'est établie comme un acteur majeur de la transformation écologique du bois.</p>
                    <p>Nous sélectionnons les meilleures essences de nos forêts pour vous proposer des bois premium de qualité exceptionnelle. Notre engagement envers la durabilité et l'innovation nous permet de vous offrir des produits respectueux de l'environnement.</p>
                    <div class="about-stats">
                        <div class="stat-card"><span class="stat-number">50+</span><span class="stat-label">Ans d'expérience</span></div>
                        <div class="stat-card"><span class="stat-number">10K+</span><span class="stat-label">Clients satisfaits</span></div>
                        <div class="stat-card"><span class="stat-number">100%</span><span class="stat-label">Éco-responsable</span></div>
                    </div>
                </div>
                <div class="about-image"><img src="./images/img1.webp" alt="Bois premium scierie" width="500" height="400" loading="lazy" decoding="async" style="aspect-ratio:5/4"></div>
            </div>
        </section>
        <section class="about-section">
            <h2 class="section-title">Notre Évolution</h2>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-year">1973</div>
                    <div class="timeline-content">
                        <h3>Fondation</h3>
                        <p>Création de la Scierie du Fargal avec une vision de qualité et d'innovation.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">1990</div>
                    <div class="timeline-content">
                        <h3>Expansion</h3>
                        <p>Modernisation des installations et augmentation de la capacité de production.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2005</div>
                    <div class="timeline-content">
                        <h3>Certification</h3>
                        <p>Obtention des certifications environnementales internationales.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2015</div>
                    <div class="timeline-content">
                        <h3>Innovation</h3>
                        <p>Introduction de technologies de sciage avancées et éco-responsables.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2020</div>
                    <div class="timeline-content">
                        <h3>Durabilité</h3>
                        <p>Engagement majeur pour la réduction de l'empreinte carbone.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2025</div>
                    <div class="timeline-content">
                        <h3>Excellence</h3>
                        <p>Leadership en bois premium français et transformation écologique.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="about-section">
            <h2 class="section-title">Nos Valeurs</h2>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">🌱</div>
                    <h3>Durabilité</h3>
                    <p>Gestion responsable des forêts et préservation de l'environnement.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">⭐</div>
                    <h3>Qualité</h3>
                    <p>Sélection rigoureuse des meilleures essences de bois français.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">🔧</div>
                    <h3>Innovation</h3>
                    <p>Techniques modernes pour un sciage précis et performant.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">💪</div>
                    <h3>Fiabilité</h3>
                    <p>Partenaire de confiance depuis plus de 50 ans.</p>
                </div>
            </div>
        </section><?php include "controleur/initIndex.php"; ?>
    </main>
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
    <script src="scripts/slider.js" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const e = document.querySelector('.menu');
            e && e.addEventListener('click', function() {
                const t = document.querySelector('.nav-links');
                t && t.classList.toggle('active')
            }), document.querySelectorAll('img').forEach(e => {
                e.alt && '' !== e.alt.trim() || (e.alt = (e.src || e.getAttribute('data-src') || '').split('/').pop().split('.')[0] || 'Image')
            })
        })
    </script>