<?php
    $title = 'Bienvenue - MathysDev.fr';
    $css_main_var = 'home.css';
    $css_includes_var = 'includes.css';
    $article_var = 'index';
    $aos_var = 'aos.min.js';
    $js_var = 'includes.js';
    $js_var_2 = 'home.js';
    ob_start();
?>

<div class="custom-cursor"></div>

<section class="overflow-hidden black-background" id="index">
    <div class="p-0 container-fluid">
        <div class="background-hero-wrapper d-flex">

            <div class="hero-container position-relative">
                <div class="title-container">
                    <!--<span class="overtitle">Bienvenue sur</span>-->
                    <h1 class="parallaxe-title mb-2">Mathysdev.fr</h1>
                    <span class="mb-4 subtitle">Étudiant Développeur & Concepteur Web</span>
                </div>
                <p class="parallax-text mb-5">
                    Développeur web full-stack junior avec des affinités PHP et<br> concepteur web avec WordPress sur Grenoble, passionné d’UI UX.
                </p>
                <a class="parallax-button btn-faded" href="#about">
                    <span class="icon arrow"></span>
                    </span>
                </a>
            </div>


            <div class="layer-1">
                <div class="layer1-cloud1-wrapper position-absolute">
                    <img class="cloud float-animation layer1-cloud1" src="/public/images/parallax/layer1_cloud1.png" alt="Image parallaxe 1">
                </div>
                <div class="layer1-cloud2-wrapper position-absolute">
                    <img class="cloud float-animation layer1-cloud2" src="/public/images/parallax/layer1_cloud2.png" alt="Image parallaxe 2">
                </div>
            </div>
            <div class="layer-2">
                <div class="layer2-cloud1-wrapper position-absolute">
                    <img class="cloud float-animation layer2-cloud1" src="/public/images/parallax/layer2_cloud1.png" alt="Image parallaxe 3">
                </div>
                <div class="layer2-cloud2-wrapper position-absolute">
                    <img class="cloud float-animation layer2-cloud2" src="/public/images/parallax/layer2_cloud2.png" alt="Image parallaxe 4">
                </div>
                <div class="layer2-cloud3-wrapper position-absolute">
                    <img class="cloud float-animation layer2-cloud3" src="/public/images/parallax/layer2_cloud3.png" alt="Image parallaxe 5">
                </div>
            </div>
            <div class="layer-3">
                <div class="layer3-cloud1-wrapper position-absolute">
                    <img class="cloud float-animation layer3-cloud1" src="/public/images/parallax/layer3_cloud1.png" alt="Image parallaxe 6">
                </div>
            </div>
            <video class="video-bg position-absolute" autoplay muted loop playsinline>
                <source src="/public/images/parallax/portfolio_web_bg_blur.mp4" type="video/mp4">
            </video>
            
        </div>

        
    </div>
</section>



<section class="aboutme white-background" id="about">
    <div class="container">
        <div class="row">
            <div class="m-auto col-lg-6 col-sm-12" data-aos="fade-right">
                <div class="text-inclinaison">
                    <h2 class="about-title mb-5">À propos de moi ?</h2>
                    <p>Depuis mes 12 ans, je m'intéresse à tout ce qui gravite autour du numérique : design graphique, vidéo, 3D... puis le développement web est devenu une passion pour moi. <img src="/public/images/emojis/Rocket.png" alt="Rocket animated" width="25" height="25"/></p>
                    <p>Aujourd'hui, j'essaye de combiner mes compétences créatives et techniques en informatique pour créer des interfaces modernes et fonctionnelles. <img src="/public/images/emojis/Technologist Light Skin Tone.png" alt="Technologist Light Skin Tone animated" width="25" height="25"/></p>
                    <!--
                    <ul class="mb-4">
                        <li>Je suis un jeune développeur Web, <b>en formation</b> qui adore apprendre.<img src="/public/images/emojis/Graduation Cap.png" alt="Graduation Cap animated" width="25" height="25"/></li>
                        <li><b>Ma passion ?</b> Le développement, la conception Web, et le Web design.<img src="/public/images/emojis/Rocket.png" alt="Rocket animated" width="25" height="25"/></li>
                        <li>Je suis actuellement en formation au sein de la licence professionnelle <b>métiers du numérique</b> à <b>l'Université Grenoble Alpes</b>.<img src="/public/images/emojis/School.png" alt="School animated" width="25" height="25"/></li>
                    </ul>
                    -->
                    <a class="btn btn-faded on-white-bg btn-xl text-uppercase mt-3" href="/a-propos">Mes compétences</a>
                </div>
            </div>

            <div class="text-center order-last about-illustration-container col-lg-6 col-sm-12">
                <img class="logo-website d-flex img-fluid" src="/public/images/portfolio/my_render_logo.webp" alt="">
                <h3 class="mt-3">Mathys</h3>
                <p>Étudiant de 20 ans <img src="/public/images/emojis/Sparkles.png" alt="Sparkles animated" width="25" height="25"/></p>
            </div>

        </div>
    </div>
</section>


<section class="about black-background m-0 overflow-hidden" id="exp-pro">
    <div class="container">
        <h2 class="mb-5">Mon expérience <span class="text-accent-black">professionnelle</span></h2>

        <div class="row">

            <div class="col-lg-6 col-sm-12 pe-5 border-end">

                <div class="experience-container mb-5">
                    <div class="d-flex align-items-center">
                        <img class="mt--5px" src="/public/images/emojis/Briefcase.png" alt="Briefcase animated" width="40" height="40">
                        <span class="experience-date ms-2">2024</span>
                    </div>
                    <h3 class="experience-title">Linaven - <span class="text-accent-black">Concepteur Web</span></h3>
                    <p class="experience-texte"><i>Stage de 3 mois au sein d'une agence Web.</i></p>
                </div>

                <div class="experience-container mb-5">
                    <div class="d-flex align-items-center">
                        <img src="/public/images/emojis/Graduation Cap.png" alt="graduation cap animated" width="40" height="40"/>
                        <span class="experience-date ms-2">2023 - 2024</span>
                    </div>
                    <h3 class="experience-title">Licence pro - <span class="text-accent-black">métiers du numérique</span></h3>
                    <p class="experience-texte"><i>Conception, rédaction et réalisation Web + Communication.</i></p>
                </div>

                <div class="experience-container mb-5">
                    <div class="d-flex align-items-center">
                        <img class="mt--5px" src="/public/images/emojis/Briefcase.png" alt="Briefcase animated" width="40" height="40">
                        <span class="experience-date ms-2">2022</span>
                    </div>
                    <h3 class="experience-title">Stage Informatique - <span class="text-accent-black">Mairie de Meylan</span></h3>
                    <p class="experience-texte"><i>Mise en place de 2 serveurs, un serveur FOG et un RDS pour le déploiement du télétravail dans la mairie.</i></p>
                </div>

            </div>

            <div class="col-lg-6 col-sm-12 ps-5">

                <div class="experience-container mb-5">
                    <div class="d-flex align-items-center">
                        <img src="/public/images/emojis/Graduation Cap.png" alt="graduation cap animated" width="40" height="40"/>
                        <span class="experience-date ms-2">2021 - 2023</span>
                    </div>
                    <h3 class="experience-title">BTS SN - <span class="text-accent-black">Informatique et Réseaux</span></h3>
                    <p class="experience-texte"><i>2 années d'informatique et de développement web avec mention très bien.</i></p>
                </div>

                <div class="experience-container mb-5">
                    <div class="d-flex align-items-center">
                        <img src="/public/images/emojis/Graduation Cap.png" alt="graduation cap animated" width="40" height="40"/>
                        <span class="experience-date ms-2">2019 - 2021</span>
                    </div>
                    <h3 class="experience-title">Bac STI2D - <span class="text-accent-black">Systèmes d'Information et Numérique</span></h3>
                    <p class="experience-texte"><i>2 années de Bac technologique avec mention bien.</i></p>
                </div>

                <div class="experience-container">
                    <h3 class="experience-title">. . .</h3>
                </div>

            </div>
            
    </div>
</section>



<section class="crea-num crea-num-background overflow-hidden" id="crea-num">
    <div class="container">
        <div class="row">
            <div class="col-lg-9 col-sm-12">
                <h2 class="mb-4">Découvrez mon portfolio sur mes <span class="text-accent-white">créations numériques </span></h2>
                <!--
                <h2 class="mb-4">Mes créations numériques</h2>
                <p>Découvrez mon portfolio sur mes créations numériques !</p>
                -->
            </div>
            <div class="col-lg-3 col-sm-12 text-center m-auto">
                <div class="button-animated-container m-auto position-relative">
                    <a class="btn btn-icon-text btn-faded on-white-bg btn-xl text-uppercase" href="https://crea-num.mathysdev.fr" target="_blank">
                        <span>Visiter le site</span>
                        <img class="btn-icon btn-icon-animation" src="/public/images/icons/arrow-up-right-from-square.webp" alt="icon de flèche droite">
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>


<!--
<section class="about black-background m-0 overflow-hidden" id="about">
    <div class="container">
        <div class="row">

            <div class="text-center d-flex about-illustration-container col-lg-4 col-sm-12">
                <img class="logo-website img-fluid" src="/public/images/portfolio/logo-black.png" alt="Logo du site version white">
            </div>
            
            <div class="m-auto text-start col-lg-8 col-sm-12" data-aos="fade-left">
                <div class="text-perspective">
                    <h2 class="about-title mb-5">MathysDev.fr c'est quoi ?</h2>
                    <p>Bienvenue sur mon site personnel dédié à mes projets de développement web. <img src="/public/images/emojis/Globe with Meridians.png" alt="Globe with Meridians animated" width="25" height="25"/></p>

                    <p>Je mélange mes compétences en <b>développement web</b>, en <b>webdesign</b> et en utilisant des créations d'IA. <img src="/public/images/emojis/Robot.png" alt="Robot animated" width="25" height="25"/></p>

                    <p class="mb-4">L'objectif est de créer des sites design pour m'entraîner et devenir encore meilleur dans ce domaine. <img src="/public/images/emojis/Smiling_Face.png" alt="Smiling Face animated" width="25" height="25"/></p>

                    <a class="btn btn-light-blue btn-xl text-uppercase mt-4 on-white-bg" id="button" href="/contacter">Questions ?</a>
                </div>
            </div>

        </div>
    </div>
</section>
-->



<section class="project-section black-background first_project_section overflow-hidden">
    <h2 class="text-center mb-5">Mes créations ? <img src="/public/images/emojis/Rocket.png" alt="Rocket animated" width="64" height="64"/></h2>
    <div class="p-0 container w-100">
        <div class="row p-0" data-aos="zoom-out-down">
            <div class="col-lg-6 col-sm-12 left-text-container">
                <h3>Licence professionnelle <br>Métiers du Numérique
                    <img src="/public/images/emojis/Graduation Cap.png" alt="Camera with Flash animated" width="40" height="40"/>
                    <img src="/public/images/emojis/Technologist Light Skin Tone.png" alt="Glowing Star animated" width="40" height="40"/>
                </h3>
                <p class="mt-4">
                    Le projet de ma licence professionnelle <b>Métiers du Numérique</b> à l'<b>Université Grenoble Alpes</b>.<br>
                </p>
                <a class="btn btn-faded btn-xl text-uppercase mt-4" href="https://mathysdev.fr/decouvrir/projet/lpro">Voir le projet</a>
            </div>
            <div class="col-lg-6 col-sm-12 order-first col-left-logo">
                <a href="https://mathysdev.fr/decouvrir/projet/lpro">
                    <img class="logo img-fluid" id="img-project" src="/public/images/portfolio/icon_lpro.jpg" alt="Image du projet Licence Pro Métiers du Numérique">
                </a>
            </div>
        </div>
    </div>
</section>



<section class="project-section black-background overflow-hidden">
    <div class="p-0 container w-100">
        <div class="row p-0 " data-aos="zoom-out-down">
            <div class="col-lg-6 col-sm-12 order-last col-right-logo">
                <a href="https://mathysdev.fr/decouvrir/projet/lumensoft">
                    <img class="logo img-fluid" id="img-project" src="/public/images/portfolio/icon_lumensoft.webp" alt="Image du projet Lumensoft">
                </a>

            </div>
            <div class="col-lg-6 col-sm-12 right-text-container">
                <h3>Lumensoft - Matériel Airsoft et <br>services d'entretien
                    <img src="/public/images/emojis/Water Pistol.png" alt="Camera with Flash animated" width="40" height="40"/>
                    <img src="/public/images/emojis/Battery.png" alt="Glowing Star animated" width="40" height="40"/>
                </h3>
                <p class="mt-4">
                    E-commerce réalisé pour la vente en ligne ainsi que la location d'airsorft et d'accessoires de l'entreprise Lumensoft.
                </p>
                <a class="btn btn-faded btn-xl text-uppercase mt-4" href="https://mathysdev.fr/decouvrir/projet/lumensoft">Voir le projet</a>
            </div>
        </div>
    </div>
</section>



<section class="project-section black-background overflow-hidden">
    <div class="p-0 container w-100">
        <div class="row p-0" data-aos="zoom-out-down">
            <div class="col-lg-6 col-sm-12 left-text-container">
                <h3>DJ - Soirées d'entreprises Grenoble
                    <img src="/public/images/emojis/DVD.png" alt="DVD animated" width="40" height="40"/>
                    <img src="/public/images/emojis/Briefcase.png" alt="Briefcase animated" width="40" height="40"/>
                </h3>
                <p class="mt-4">
                    DJ Soirée d'entreprise Grenoble est un site vitrine promouvant les services de DJ de Pixa Event sur Grenoble.
                </p>
                <a class="btn btn-faded btn-xl text-uppercase mt-3" href="https://mathysdev.fr/decouvrir/projet/dj-entreprise-grenoble">Voir le projet</a>
            </div>
            <div class="col-lg-6 col-sm-12 order-first col-left-logo">
                <a href="https://mathysdev.fr/decouvrir/projet/dj-entreprise-grenoble">
                    <img class="logo img-fluid" id="img-project" src="/public/images/portfolio/icon_djentreprisegrenoble.webp" alt="Image du projet DJ soirée d'entreprise Grenoble">
                </a>
            </div>
        </div>
    </div>
</section>



<section class="project-section black-background overflow-hidden">
    <div class="p-0 container w-100">
        <div class="row p-0 " data-aos="zoom-out-down">
            <div class="col-lg-6 col-sm-12 order-last col-right-logo">
                <a href="https://mathysdev.fr/decouvrir/projet/nightfocus">
                    <img class="logo img-fluid" id="img-project" src="/public/images/portfolio/icon_nightfocus.jpg" alt="Image du projet NightFocus">
                </a>
            </div>
            <div class="col-lg-6 col-sm-12 right-text-container">
                <h3>NightFocus - La plateforme de <br>partage photographique
                    <img src="/public/images/emojis/Camera with Flash.png" alt="Camera with Flash animated" width="40" height="40"/>
                    <img src="/public/images/emojis/Glowing Star.png" alt="Glowing Star animated" width="40" height="40"/>
                </h3>
                <p class="mt-4">Ce projet est un réseau social codé à la main en PHP pur et a pour objectif de renforcer mes compétences et la gestion de base de données.</p>
                <a class="btn btn-faded btn-xl text-uppercase mt-3" href="https://mathysdev.fr/decouvrir/projet/nightfocus">Voir le projet</a>
            </div>
        </div>
    </div>
</section>




<section class="project-section black-background last-project-section overflow-hidden">
    <div class="p-0 container w-100 text-center" data-aos="fade-up" data-aos-anchor-placement="center-center">
        <h2 class="mb-5">Voir les autres projets ? <img src="/public/images/emojis/Magic Wand.png" alt="Magic Wand animated" width="64" height="64"/></h2>
        <a class="btn btn-light-blue btn-xl text-uppercase" href="/decouvrir">Découvrir</a>
    </div>
</section>

<?php
    $content = ob_get_clean();
    require 'template.php';