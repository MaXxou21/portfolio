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
                <p class="parallax-text mb-4">
                    Développeur web full-stack junior avec des affinités PHP. Concepteur web WordPress sur Grenoble,<br> passionné d’UI UX, de design et de création numérique.
                </p>
                <span class="d-block span-sub-intro mb-5"><i>-Multidisciplinaire, Curieux, Passionné-</i></span>
                <a class="parallax-button btn-faded" href="#about">
                    <span class="icon arrow"></span>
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







<section class="aboutme  white-background" id="about">
    <div class="container">
        <div class="row">
            <div class="m-auto col-lg-8 col-sm-12" data-aos="fade-right">
                <div class="text-inclinaison hover-animated">
                    <h2 class="about-title mb-5">A propos de moi ? <img src="/public/images/emojis/Star.png" alt="Star animated" width="70" height="70"/></h2>
                    <div class="d-flex mb-4 scale-01">
                        <img class="about-emoji me-3" src="/public/images/emojis/Rocket.png" alt="Rocket animated"/>
                        <div>
                            <p class="fs-4 fw-semibold">Depuis mes 12 ans, je m'intéresse à tout ce qui gravite autour du numérique :</p>
                            <p>Le Design Graphique, 3D, Vidéo, Photographie... puis le <span class="text-accent-white">Développement Web</span> est devenu une vraie passion pour moi.</p>
                        </div>
                    </div>
                    
                    <div class="d-flex scale-01">
                        <img class="about-emoji me-3" src="/public/images/emojis/Technologist Light Skin Tone.png" alt="Technologist Light Skin Tone animated"/>
                        <div>
                            <p class="fs-4 fw-semibold">Aujourd'hui, j'essaye de combiner mes <span class="text-accent-white">compétences créatives</span> et <span class="text-accent-white">techniques en informatique</span> pour créer des interfaces modernes et fonctionnelles.</p>
                            <a class="btn btn-faded btn-xl text-uppercase mt-2" href="/a-propos">Mon parcours</a>
                        </div>
                    </div>
                    
                </div>
            </div>

            <div class="text-center order-last m-auto about-illustration-container col-lg-4 col-sm-12">
                <img class="logo-website d-flex img-fluid" src="/public/images/portfolio/my_render_logo.webp" alt="Avatar de Mathys">
                <h3 class="mt-3">Mathys</h3>
                <p class="mb-0">Étudiant de 22 ans <img src="/public/images/emojis/Sparkles.png" alt="Sparkles animated" width="25" height="25"/></p>
            </div>

        </div>
    </div>
</section>






<section class="skills-section black-background">
    <div class="container-fluid text-center">
        <h2 class="mb-5"># Mes compétences</h2>
        <div class="row" data-aos="fade-up">

            <div class="col-lg-4 col-sm-12">
                <h3 class="mb-4">Développement <br>Web <img src="/public/images/emojis/Globe with Meridians.png" alt="Globe with Meridians animated" width="40" height="40"/></h3>
                <ul class="p-0 mb-5 mb-lg-0">
                    <li class="badge text-bg-light">#HTML</li>
                    <li class="badge text-bg-light">#CSS</li>
                    <li class="badge text-bg-light">#JavaScript</li>
                    <li class="badge text-bg-light">#PHP</li>
                    <li class="badge text-bg-light">#SQL</li>
                    <li class="badge text-bg-light">#Python</li>
                    <li class="badge text-bg-light">#Bootstrap</li>
                    <li class="badge text-bg-light">#Tailwind</li>
                    <li class="badge text-bg-light">#Git</li>
                    <li class="badge text-bg-light">#API REST</li>
                    <li class="badge text-bg-light">#Document Object Model (DOM)</li>
                    <li class="badge text-bg-light">#Gestion de VPS</li>
                </ul>
            </div>

            <div class="col-lg-4 col-sm-12">
                <h3 class="mb-4">Conception<br> Web <img src="/public/images/emojis/Hammer and Wrench.png" alt="Hammer and Wrench animated" width="40" height="40"/></h3>
                <ul class="p-0 mb-5 mb-lg-0">
                    <li class="badge text-bg-light">#Webmaster</li>
                    <li class="badge text-bg-light">#WordPress</li>
                    <li class="badge text-bg-light">#Elementor</li>
                    <li class="badge text-bg-light">#Référencement SEO</li>
                    <li class="badge text-bg-light">#Intégration</li>
                    <li class="badge text-bg-light">#Méthodes agiles</li>
                    <li class="badge text-bg-light">#Scrum</li>
                    <li class="badge text-bg-light">#Gestion de projet</li>
                    <li class="badge text-bg-light">#Product Value Proposition</li>
                    <li class="badge text-bg-light">#Design thinking</li>
                    <li class="badge text-bg-light">#Rédaction Web</li>
                </ul>
            </div>

            <div class="col-lg-4 col-sm-12">
                <h3 class="mt-3 mb-lg-5 mb-4">Webdesign <img src="/public/images/emojis/Artist Palette.png" alt="Artist Palette animated" width="40" height="40"/></h3>
                <ul class="p-0 mb-5 mb-lg-0">
                    <li class="badge text-bg-light">#UI/UX Design</li>
                    <li class="badge text-bg-light">#Figma</li>
                    <li class="badge text-bg-light">#Wireframing</li>
                    <li class="badge text-bg-light">#Responsive Design</li>
                    <li class="badge text-bg-light">#Ergonomie</li>
                    <li class="badge text-bg-light">#Photoshop</li>
                    <li class="badge text-bg-light">#Lightroom Classic</li>
                    <li class="badge text-bg-light">#Premiere pro</li>
                    <li class="badge text-bg-light">#Design sonore</li>
                    <li class="badge text-bg-light">#Sémiotique</li>
                </ul>
            </div>
        </div>
        <div class="row mt-5" data-aos="fade-up">
            <div class="col-lg-8 col-sm-12 m-auto">
                <h3 class="mb-4">Autres <br>comptétences <img src="/public/images/emojis/Sparkles.png" alt="Sparkles animated" width="40" height="40"/></h3>
                <ul class="p-0 mb-5 mb-lg-0">
                    <li class="badge text-bg-light">#Science de l'info-com</li>
                    <li class="badge text-bg-light">#droits de l'internet</li>
                    <li class="badge text-bg-light">#stratégie des organisations</li>
                    <li class="badge text-bg-light">#Communication des entreprises</li>
                    <li class="badge text-bg-light">#Webmarketing</li>
                    <li class="badge text-bg-light">#Socio-économie</li>
                    <li class="badge text-bg-light">#Vidéo</li>
                    <li class="badge text-bg-light">#Photographie</li>
                    <li class="badge text-bg-light">#Design Sonore</li>
                    <li class="badge text-bg-light">#Sémiotique</li>
                </ul>
            </div>
        </div>


    </div>
</section>






<section class="crea-num crea-num-background overflow-hidden" id="crea-num">
    <div class="container crea-num-container">
        <div class="row text-center">
            <h2 class="mb-5">Découvrez mon portfolio sur<br> <span class="text-accent-white">Mes créations <div class="text-writing">numériques</div> </span></h2>
            <div class="button-animated-container m-auto position-relative">
                <a class="btn btn-icon-text btn-faded on-white-bg btn-xl text-uppercase" href="https://crea-num.mathysdev.fr" target="_blank" id="btn-crea-num">
                    <span>Visiter le site</span>
                    <img class="btn-icon btn-icon-animation" src="/public/images/icons/arrow-up-right-from-square.webp" alt="icon de flèche droite">
                </a>
            </div>

        </div>
    </div>
</section>









<section class="about pure-black-background m-0 overflow-hidden" id="exp-pro">
    <div class="container">
        <h2 class="mb-5">Mon expérience <span class="text-accent-black">professionnelle</span></h2>

        <div class="row">

            <div class="col-lg-6 col-sm-12 pe-lg-5 border-end">

                <div class="experience-container mb-5">
                    <div class="d-flex align-items-center">
                        <img class="mt--5px" src="/public/images/emojis/Briefcase.png" alt="Briefcase animated" width="40" height="40">
                        <span class="experience-date ms-2">2024</span>
                    </div>
                    <h3 class="experience-title">Linaven - <span class="text-accent-black">Concepteur Web</span></h3>
                    <p class="experience-texte"><i>Stage au sein d'une agence Web.</i></p>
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

            <div class="col-lg-6 col-sm-12 ps-lg-5">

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












<section class="project-section black-background first_project_section overflow-hidden">
    <h2 class="text-center mb-5">Mes projets <span class="text-accent-black">Web ?</span> <img src="/public/images/emojis/Rocket.png" alt="Rocket animated" width="64" height="64"/></h2>
    <div class="container w-100">
        <div class="row" data-aos="zoom-out-down">
            <div class="col-lg-6 col-sm-12 left-text-container">
                <h3>Licence professionnelle <br>Métiers du Numérique
                    <img src="/public/images/emojis/Graduation Cap.png" alt="Camera with Flash animated" width="40" height="40"/>
                    <img src="/public/images/emojis/Technologist Light Skin Tone.png" alt="Glowing Star animated" width="40" height="40"/>
                </h3>
                <p class="mt-4 light-gray-text">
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
    <div class="container w-100">
        <div class="row" data-aos="zoom-out-down">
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
                <p class="mt-4 light-gray-text">
                    E-commerce réalisé pour la vente en ligne ainsi que la location d'airsorft et d'accessoires de l'entreprise Lumensoft.
                </p>
                <a class="btn btn-faded btn-xl text-uppercase mt-4" href="https://mathysdev.fr/decouvrir/projet/lumensoft">Voir le projet</a>
            </div>
        </div>
    </div>
</section>



<section class="project-section black-background overflow-hidden">
    <div class="container w-100">
        <div class="row" data-aos="zoom-out-down">
            <div class="col-lg-6 col-sm-12 left-text-container">
                <h3>DJ - Soirées d'entreprises Grenoble
                    <img src="/public/images/emojis/DVD.png" alt="DVD animated" width="40" height="40"/>
                    <img src="/public/images/emojis/Briefcase.png" alt="Briefcase animated" width="40" height="40"/>
                </h3>
                <p class="mt-4 light-gray-text">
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
    <div class="container w-100">
        <div class="row" data-aos="zoom-out-down">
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
                <p class="mt-4 light-gray-text">Ce projet est un réseau social codé à la main en PHP pur et a pour objectif de renforcer mes compétences et la gestion de base de données.</p>
                <a class="btn btn-faded btn-xl text-uppercase mt-3" href="https://mathysdev.fr/decouvrir/projet/nightfocus">Voir le projet</a>
            </div>
        </div>
    </div>
</section>




<section class="project-section black-background last-project-section overflow-hidden">
    <div class="container w-100 text-center" data-aos="fade-up" data-aos-anchor-placement="center-center">
        <h2 class="mb-5">Voir les <span class="text-accent-black">autres projets ?</span> <img src="/public/images/emojis/Magic Wand.png" alt="Magic Wand animated" width="64" height="64"/></h2>
        <a class="btn btn-light-blue btn-xl text-uppercase" href="/decouvrir">Découvrir</a>
    </div>
</section>

<?php
    $content = ob_get_clean();
    require 'template.php';