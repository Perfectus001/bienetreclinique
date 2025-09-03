<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>BIEN-ETRE CLINIQUE MEDICALE|</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  @include('front.partials.styles')

  <!-- =======================================================
  * Template Name: Medilab
  * Template URL: https://bootstrapmade.com/medilab-free-medical-bootstrap-theme/
  * Updated: Aug 07 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

  <header id="header" class="header sticky-top">

    <div class="topbar d-flex align-items-center">
      <div class="container d-flex justify-content-center justify-content-md-between">
        <div class="contact-info d-flex align-items-center">
          <i class="bi bi-envelope d-flex align-items-center"><a href="mailto:contact@example.com">contact@bienetreclinique.com</a></i>
          <i class="bi bi-phone d-flex align-items-center ms-4"><span>+ (509) 41 96 9504</span></i>
        </div>
        <div class="social-links d-none d-md-flex align-items-center">
          <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
          <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
          <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
        </div>
      </div>
    </div><!-- End Top Bar -->

    <div class="branding d-flex align-items-center">

      <div class="container position-relative d-flex align-items-center justify-content-between">
        <a href="index.html" class="logo d-flex align-items-center me-auto">
          <!-- Uncomment the line below if you also wish to use an image logo -->
           <img src="{{asset('front/assets/img/clin.jpg')}}" alt=""> 
          
        </a>

        <nav id="navmenu" class="navmenu">
          <ul>
            <li><a href="#hero" class="active">ACCUEIL<br></a></li>
            <li><a href="#about">A PROPOS</a></li>
            <li><a href="#services">DOMAINES D'INTERVENTION</a></li>
            <li><a href="#departments">TSA</a>
            <!--<li><a href="#doctors">Doctors</a></li>-->
            
            <li><a href="#contact">CONTACT</a></li>
          </ul>
          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        <a class="cta-btn d-none d-sm-block" href="{{route('dashboard')}}">PRENDRE RENDEZ-VOUS</a>

      </div>

    </div>

  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section light-background">

      <img src="{{asset('front/assets/img/12.webp')}}" alt="" data-aos="fade-in">

      <div class="container position-relative">

        <div class="welcome position-relative" data-aos="fade-down" data-aos-delay="100">
          <!--<h2>BIEN ETRE CLINIQUE MÉDICALE</h2>
          <p>Pour que vos enfants grandissent en santé<br/>

    <span style="text-decoration: underline;">Pédiatrie en clinique privée</span></p>
        </div>-->
        <!-- End Welcome -->

        <!--<div class="content row gy-4">
          <div class="col-lg-4 d-flex align-items-stretch">
            <div class="why-box" data-aos="zoom-out" data-aos-delay="200">
              <h3>Pourquoi choisir Bien-être Clinique Médicale?</h3>
              <p>
              Parce que nou priorisons la sante et le bien-être des enfants   
            </p>
              <div class="text-center">
                <a href="#about" class="more-btn"><span>Lire plus</span> <i class="bi bi-chevron-right"></i></a>
              </div>
            </div>
          </div>
          

          
        </div>-->
        <!-- End  Content-->

      </div>

    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">

      <div class="container">

        <div class="row gy-4 gx-5">

          <div class="col-lg-6 position-relative align-self-start" data-aos="fade-up" data-aos-delay="200">
            <img src="assets/img/about.jpg" class="img-fluid" alt="">
            <img src="{{asset('front/assets/img/3.jpg')}}" class="">
          </div>

          <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="100">
            <h3>À propos de nous</h3>
            <p>
              
            Bien-être clinique médecale a pour mission d’être la meilleure alternative au 
            système de santé public. Nous croyons fermement que l’accès aux soins de santé privés 
            représente une excellente option pour une clientèle soucieuse de sa santé qui souhaite 
            avoir accès à des soins de santé prodigués dans les délais les plus courts, et ce sans 
            compromis sur la qualité du service.   
          </p>
            <ul>
              <li>
                <i class="fa-solid fa-vial-circle-check"></i>
                <div>
                  <h5>Nos objectifs</h5>
                  <p>Le service de pédiatrie accueille les enfants depuis la naissance jusqu’à l’âge de 15 ans pour toute pathologie médicale ou chirurgicale. L’objectif du service est de favoriser une guérison rapide et un développement psychomoteur harmonieux de l’enfant.</p>
                </div>
              </li>
              <li>
                <i class="fa-solid fa-pump-medical"></i>
                <div>
                  <h5>Urgences</h5>
                  <p>A l’arrivée dans le service, les enfants sont pris en charge par une équipe pluridisciplinaire (Pédiatre, Résident, Interne, Infirmières, Puéricultrices, Auxiliaires  et Psychologues) lorsque nécessaire.</p>
                </div>
              </li>
             <!-- <li>
                <i class="fa-solid fa-heart-circle-xmark"></i>
                <div>
                  <h5>Voluptatem et qui exercitationem</h5>
                  <p>Et velit et eos maiores est tempora et quos dolorem autem tempora incidunt maxime veniam</p>
                </div>
              </li>-->
            </ul>
          </div>

        </div>

      </div>

    </section><!-- /About Section -->

    <!-- Stats Section -->
   <!-- <section id="stats" class="stats section light-background">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-3 col-md-6 d-flex flex-column align-items-center">
            <i class="fa-solid fa-user-doctor"></i>
            <div class="stats-item">
              <span data-purecounter-start="0" data-purecounter-end="85" data-purecounter-duration="1" class="purecounter"></span>
              <p>Doctors</p>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 d-flex flex-column align-items-center">
            <i class="fa-regular fa-hospital"></i>
            <div class="stats-item">
              <span data-purecounter-start="0" data-purecounter-end="18" data-purecounter-duration="1" class="purecounter"></span>
              <p>Departments</p>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 d-flex flex-column align-items-center">
            <i class="fas fa-flask"></i>
            <div class="stats-item">
              <span data-purecounter-start="0" data-purecounter-end="12" data-purecounter-duration="1" class="purecounter"></span>
              <p>Research Labs</p>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 d-flex flex-column align-items-center">
            <i class="fas fa-award"></i>
            <div class="stats-item">
              <span data-purecounter-start="0" data-purecounter-end="150" data-purecounter-duration="1" class="purecounter"></span>
              <p>Awards</p>
            </div>
          </div>

        </div>

      </div>

    </section>
-->
    <!-- Services Section -->
    <section id="services" class="services section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Nos domaines d'intervention</h2>
        <p>Exemples de problèmes courants chez l’enfant pouvant être évalués en pédiatrie chez Bien-être clinique médicale</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="service-item  position-relative">
              <div class="icon">
              <i class="fa-solid fa-arrow-up-right-dots"></i>
              </div>
              <a href="#" class="stretched-link">
                <h3>Suivi de Croissance et Développement
                </h3>
              </a>
              <p>Surveillance de la croissance (taille, poids, périmètre crânien)
Évaluation du développement psychomoteur et cognitif
Dépistage des troubles du développement et du comportement
</p>
            </div>
          </div><!-- End Service Item -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="service-item position-relative">
              <div class="icon">
              <i class="fa-solid fa-lungs-virus"></i>
              </div>
              <a href="#" class="stretched-link">
                <h3>Soins des Maladies Infantiles Courantes
                </h3>
              </a>
              <p>Traitement des infections respiratoires (bronchiolite, pneumonie, rhume, etc.)
Prise en charge des maladies virales (rougeole, varicelle, grippe, etc.)
Soins des infections gastro-intestinales (diarrhée, vomissements)
</p>
            </div>
          </div><!-- End Service Item -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="service-item position-relative">
              <div class="icon">
              <i class="fa-solid fa-syringe"></i>
              </div>
              <a href="#" class="stretched-link">
                <h3>Vaccination et Prévention
                </h3>
              </a>
              <p>Administration des vaccins obligatoires et recommandés
Conseils sur la prévention des maladies infantiles
Suivi des carnets de vaccination
</p>
            </div>
          </div><!-- End Service Item -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
            <div class="service-item position-relative">
              <div class="icon">
              <i class="fa-brands fa-nutritionix"></i>
              </div>
              <a href="#" class="stretched-link">
                <h3>Nutrition et Alimentation
                </h3>
              </a>
              <p>Conseils sur l’allaitement et le sevrage
Suivi de l’alimentation et des carences nutritionnelles
Prise en charge de l’obésité infantile
</p>
              <a href="#" class="stretched-link"></a>
            </div>
          </div><!-- End Service Item -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
            <div class="service-item position-relative">
              <div class="icon">
                <i class="fas fa-wheelchair"></i>
              </div>
              <a href="#" class="stretched-link">
                <h3>Urgences Pédiatriques
                </h3>
              </a>
              <p>Prise en charge des fièvres élevées et crises convulsives
Soins des blessures, brûlures et intoxications
Gestion des allergies sévères et réactions anaphylactiques
</p>
              <a href="#" class="stretched-link"></a>
            </div>
          </div><!-- End Service Item -->
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
            <div class="service-item position-relative">
              <div class="icon">
              <i class="fa-solid fa-user-graduate"></i>
              </div>
              <a href="#" class="stretched-link">
                <h3>Troubles du Comportement et de l’Apprentissage

                </h3>
              </a>
              <p>Détection et suivi des troubles du langage, dyslexie, TDAH
Conseils aux parents sur l’éducation et la gestion des émotions
Collaboration avec psychologues et orthophonistes
</p>
              <a href="#" class="stretched-link"></a>
            </div>
          </div>
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
            <div class="service-item position-relative">
              <div class="icon">
              <i class="fa-solid fa-head-side-virus"></i>
              </div>
              <a href="#" class="stretched-link">
                <h3>Maladies Chroniques et Génétiques

                </h3>
              </a>
              <p>Suivi des enfants asthmatiques, diabétiques, drépanocytaires
Prise en charge des maladies héréditaires et métaboliques
Accompagnement des familles dans le suivi des pathologies lourdes
</p>
              <a href="#" class="stretched-link"></a>
            </div>
          </div>
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
            <div class="service-item position-relative">
              <div class="icon">
              <i class="fa-solid fa-user-check"></i>
              </div>
              <a href="#" class="stretched-link">
                <h3>Santé Mentale et Bien-être Émotionnel

                </h3>
              </a>
              <p>Suivi des troubles anxieux et dépressifs chez l’enfant
Accompagnement des enfants en situation de stress ou de traumatisme
Travail en collaboration avec des pédopsychiatres</p>
              <a href="#" class="stretched-link"></a>
            </div>
          </div>
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
            <div class="service-item position-relative">
              <div class="icon">
              <i class="fa-solid fa-hands-holding-child"></i>
              </div>
              <a href="#" class="stretched-link">
                <h3>Santé Néonatale et Périnatale</h3>
              </a>
              <p>Examens médicaux du nouveau-né
Détection des malformations congénitales
Suivi des prématurés et des bébés à risque</p>
              <a href="#" class="stretched-link"></a>
            </div>
          </div><!-- End Service Item -->

        </div>

      </div>

    </section><!-- /Services Section -->


    <!-- Departments Section -->
    <section id="departments" class="departments section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>
Clinique d’évaluation
du TSA</h2>
        <p>Certaines attitudes et comportements peuvent indiquer la nécessité d’une évaluation approfondie. Voici les principaux signes à surveiller :</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row">
          <div class="col-lg-3">
            <ul class="nav nav-tabs flex-column">
              <li class="nav-item">
                <a class="nav-link active show" data-bs-toggle="tab" href="#departments-tab-1">Difficultés de communication</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#departments-tab-2">Défis dans les interactions sociales et le jeu</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#departments-tab-3">Comportements répétitifs et intérêts spécifiques</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#departments-tab-4">Sensibilités sensorielles</a>
              </li>
              
            </ul>
          </div>
          <div class="col-lg-9 mt-4 mt-lg-0">
            <div class="tab-content">
              <div class="tab-pane active show" id="departments-tab-1">
                <div class="row">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>Difficultés de communication</h3>
                    <p class="fst-italic">
                      <ul>
                        <li>Absence ou réponse limitée lorsqu’on l’appelle par son prénom.</li>
                        <li>Évitement du contact visuel.</li>
                        <li>Difficulté à interagir avec les autres.</li>
                        <li>Manque de réciprocité dans les conversations.</li>
                       
                      </ul>
                    </p>
                    
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                    <img src="assets/img/departments-1.jpg" alt="" class="img-fluid">
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="departments-tab-2">
                <div class="row">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>Défis dans les interactions sociales et le jeu</h3>
                    <p class="fst-italic">
                      <ul>
                        <li>Intérêts de jeu limités et/ou jeu principalement solitaire ou en parallèle.</li>
                        <li>Jeu symbolique et imaginaire limité.</li>
                        <li>Difficulté à comprendre et exprimer ses émotions et celles des autres.</li>
                        <li>Difficulté à s’engager et à jouer avec d’autres enfants.</li>
                       
                      </ul>
                    </p>
                    
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                    <img src="assets/img/departments-2.jpg" alt="" class="img-fluid">
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="departments-tab-3">
                <div class="row">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>Comportements répétitifs et intérêts spécifiques</h3>
                    <p class="fst-italic">
                      <ul>
                        <li>Gestes répétitifs (comme battre des mains ou se balancer).</li>
                        <li>Focalisation intense sur certains objets ou activités, au détriment d’autres.</li>
                        <li>Présence de rigidité comportementale et cognitive.</li>
                        <li>Manque de flexibilité dans les routines (réactions difficiles lors des transitions, des changements et des imprévus).</li>
                      </ul>
                    </p>
                    
                  </div>
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                    <img src="assets/img/departments-3.jpg" alt="" class="img-fluid">
                  </div>
                </div>
              </div>
              <div class="tab-pane" id="departments-tab-4">
                <div class="row">
                  <div class="col-lg-8 details order-2 order-lg-1">
                    <h3>Sensibilités sensorielles</h3>
                    <p class="fst-italic"> Réactions inhabituelles à certains sons, lumières, textures ou sensations physiques.</p>
                    
                  <div class="col-lg-4 text-center order-1 order-lg-2">
                    <img src="assets/img/1.jpg" alt="" class="img-fluid">
                  </div>
                </div>
              </div>
              
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Departments Section -->

    

    <!-- Gallery Section -->
    <section id="gallery" class="gallery section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Galerie</h2>
        
      </div><!-- End Section Title -->

      <div class="container-fluid" data-aos="fade-up" data-aos-delay="100">

        <div class="row g-0">

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="{{asset('front/assets/img/3.jpg')}}" class="glightbox" data-gallery="images-gallery">
                <img src="{{asset('front/assets/img/3.jpg')}}" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="{{asset('front/assets/img/5.jpg')}}" class="glightbox" data-gallery="images-gallery">
                <img src="{{asset('front/assets/img/5.jpg')}}" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="{{asset('front/assets/img/6.jpg')}}" class="glightbox" data-gallery="images-gallery">
                <img src="{{asset('front/assets/img/6.jpg')}}" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="{{asset('front/assets/img/4.jpg')}}" class="glightbox" data-gallery="images-gallery">
                <img src="{{asset('front/assets/img/4.jpg')}}" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="{{asset('front/assets/img/12.webp')}}" class="glightbox" data-gallery="images-gallery">
                <img src="{{asset('front/assets/img/12.webp')}}" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="{{asset('front/assets/img/8.jpg')}}" class="glightbox" data-gallery="images-gallery">
                <img src="{{asset('front/assets/img/8.jpg')}}" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="{{asset('front/assets/img/14.webp')}}" class="glightbox" data-gallery="images-gallery">
                <img src="{{asset('front/assets/img/14.webp')}}" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

          <div class="col-lg-3 col-md-4">
            <div class="gallery-item">
              <a href="{{asset('front/assets/img/13.webp')}}" class="glightbox" data-gallery="images-gallery">
                <img src="{{asset('front/assets/img/13.webp')}}" alt="" class="img-fluid">
              </a>
            </div>
          </div><!-- End Gallery Item -->

        </div>
      </div>

    </section><!-- /Gallery Section -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Contact</h2>
      
      </div><!-- End Section Title -->

      <div class="mb-5" data-aos="fade-up" data-aos-delay="200">
      <iframe style="border:0; width: 100%; height: 270px;" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d945.7215869281274!2d-72.29066631290964!3d18.53403735941577!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8eb9e76e149e0feb%3A0x72df8f8e7f9460!2sPure%20Bien-Etre%20Clinique!5e0!3m2!1sfr!2sht!4v1739911041859!5m2!1sfr!2sht" frameborder="0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      
      </div><!-- End Google Maps -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-4">
            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
              <i class="bi bi-geo-alt flex-shrink-0"></i>
              <div>
                <h3>Emplacement</h3>
                <p>341, Angle Delmas 77 et Autoroute de Delmas .</p>
              </div>
            </div><!-- End Info Item -->

            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
              <i class="bi bi-telephone flex-shrink-0"></i>
              <div>
                <h3>Appelez-nous</h3>
                <p>+(509) 41 96 95 04</p>
              </div>
            </div><!-- End Info Item -->

            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="500">
              <i class="bi bi-envelope flex-shrink-0"></i>
              <div>
                <h3>Envoyez-nous un e-mail</h3>
                <p>contact@purebienetrecinique.com</p>
              </div>
            </div><!-- End Info Item -->

          </div>

          <div class="col-lg-8">
            <form action="#" method="POST" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
          
            <div class="row gy-4">

                <div class="col-md-6">
                  <input type="text" name="nom" class="form-control" placeholder="Votre nom" required="">
                </div>

                <div class="col-md-6 ">
                  <input type="email" class="form-control" name="email" placeholder="votre  Email" required="">
                </div>

                <div class="col-md-12">
                  <input type="text" class="form-control" name="sujet" placeholder="Sujet" required="">
                </div>

                <div class="col-md-12">
                  <textarea class="form-control" name="message" rows="6" placeholder="Message" required=""></textarea>
                </div>

                <div class="col-md-12 text-center">
                  <div class="loading">Loading</div>
                  <div class=""></div>
                  <div class="sent-message">Votre message a été envoyé. Merci!</div>

                  <button type="submit">Envoyer un message</button>
                </div>

              </div>
            </form>
          </div><!-- End Contact Form -->

        </div>

      </div>

    </section><!-- /Contact Section -->

  </main>

  <footer id="footer" class="footer light-background">

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="index.html" class="logo d-flex align-items-center">
            <span class="sitename">Pure Bien Etre Clinique</span>
          </a>
          <div class="footer-contact pt-3">
          <p>341, Angle Delmas 77 et Autoroute de Delmas.</p>
           
            <p class="mt-3"><strong>Telephone:</strong> <span>+(509) XX XX XX XX</span></p>
            <p><strong>Email:</strong> <span>contact@purebienetrecinique.com</span></p>
          </div>
          <div class="social-links d-flex mt-4">
            <a href=""><i class="bi bi-twitter-x"></i></a>
            <a href=""><i class="bi bi-facebook"></i></a>
            <a href=""><i class="bi bi-instagram"></i></a>
            <a href=""><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Liens utiles</h4>
          <ul>
            <li><a href="#">ACCUEIL</a></li>
            <li><a href="#">A PROPOS</a></li>
            <li><a href="#">DOMAINES D'INTERVENTION</a></li>
            <li><a href="#">PRENDRE RENDEZ-VOUS</a></li>
            
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Nos services</h4>
          <ul>
            <li><a href="#">Pédiatrie</a></li>
           
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>domaines d'intervenstions</h4>
          <ul>
            <li><a href="#">Vaccination et prevention</a></li>
            <li><a href="#">Suivi de Croissance et Développement
            </a></li>
            <li><a href="#">Soins des Maladies Infantiles Courantes
            </a></li>
            <li><a href="#">Nutrition et Alimentation
            </a></li>
            <li><a href="#">Urgences Pédiatriques</a></li>
          </ul>
        </div>
    <!--
        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Nobis illum</h4>
          <ul>
            <li><a href="#">Ipsam</a></li>
            <li><a href="#">Laudantium dolorum</a></li>
            <li><a href="#">Dinera</a></li>
            <li><a href="#">Trodelas</a></li>
            <li><a href="#">Flexo</a></li>
          </ul>
        </div>
      -->
      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">Terminal Of Technology</strong> <span>All Rights Reserved</span></p>
      <div class="credits">
        <!-- All the links in the footer should remain intact. -->
        <!-- You can delete the links only if you've purchased the pro version. -->
        <!-- Licensing information: https://bootstrapmade.com/license/ -->
        <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
       
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  @include('front.partials.scripts')

</body>

</html>