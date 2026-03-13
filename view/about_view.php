<?php
    $title = 'A propos - MathysDev.fr';
    $css_main_var = 'about.css';
    $css_includes_var = 'includes.css';
    $article_var = 'about';
    $aos_var = 'aos.min.js';
    $js_var = 'includes.js';
    $js_var_2 = 'cursor.js';
    ob_start();
?>

<div class="custom-cursor"></div>

<section class="hero-title black-background m-0">
    <div class="container">
        <h1 class="mb-4">A propos de moi</h1>
        <p>Apprenti développeur, webmaster, webdesigner</p>
    </div>
</section>

<script>
    // Script pour gérer le carousel "A propos"
    document.addEventListener('DOMContentLoaded', () => {
        const navItems = Array.from(document.querySelectorAll('.title-nav-item'));
        const contentItems = Array.from(document.querySelectorAll('.content-item'));
        const contentPane = document.querySelector('.content-pane');
        const aboutSection = document.querySelector('#about-container');

        if (!navItems.length || !contentItems.length || !contentPane || !aboutSection) {
            return;
        }

        const lastIndex = Math.min(navItems.length, contentItems.length) - 1;
        let activeIndex = navItems.findIndex((item) => item.classList.contains('active'));

        if (activeIndex < 0 || activeIndex > lastIndex) {
            activeIndex = 0;
        }

        function setActiveIndex(index) {
            if (index < 0 || index > lastIndex || index === activeIndex) {
                return;
            }
            activeIndex = index;
            updateUI();
        }

        function updateUI() {
            navItems.forEach((el, index) => {
                el.classList.toggle('active', index === activeIndex);
            });

            contentItems.forEach((el, index) => {
                // Ne supprime pas les autres classes utilitaires (ex: mb-5)
                el.classList.remove('active', 'prev', 'next', 'hidden-top', 'hidden-bottom');

                if (index === activeIndex) {
                    el.classList.add('active');
                } else if (index === activeIndex - 1) {
                    el.classList.add('prev');
                } else if (index === activeIndex + 1) {
                    el.classList.add('next');
                } else if (index < activeIndex - 1) {
                    el.classList.add('hidden-top');
                } else {
                    el.classList.add('hidden-bottom');
                }
            });
        }

        navItems.forEach((item, index) => {
            item.addEventListener('click', () => setActiveIndex(index));
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowUp' || e.key === 'ArrowLeft') {
                setActiveIndex(activeIndex - 1);
            } else if (e.key === 'ArrowDown' || e.key === 'ArrowRight') {
                setActiveIndex(activeIndex + 1);
            }
        });

        let wheelLocked = false;
        aboutSection.addEventListener('wheel', (e) => {
            if (Math.abs(e.deltaY) < 10) {
                return;
            }

            const goingDown = e.deltaY > 0;
            const canGoDown = activeIndex < lastIndex;
            const canGoUp = activeIndex > 0;
            const shouldCaptureScroll = (goingDown && canGoDown) || (!goingDown && canGoUp);

            // Tant que le carousel peut naviguer, il capte la molette et bloque le scroll page.
            if (!shouldCaptureScroll) {
                return;
            }

            e.preventDefault();

            // Meme pendant la temporisation, on continue de bloquer le scroll page.
            if (wheelLocked) {
                return;
            }

            wheelLocked = true;
            window.setTimeout(() => {
                wheelLocked = false;
            }, 120);

            if (goingDown) {
                setActiveIndex(activeIndex + 1);
            } else {
                setActiveIndex(activeIndex - 1);
            }
        }, { passive: false });

        updateUI();
    });

    
</script>

<section class="about-section white-background" id="about-section">
    <div class="container-fluid" id="about-container">
        <div class="row">

            <h2 class="about-title mb-4">Qui suis-je ?</h2>

            <div class="col-lg-6 col-sm-12 m-auto nav-title-pane" data-aos="fade-right">

                <div class="title-nav-item active mb-1">
                    <span class="m-0 title-nav" id="title-nav-1">A propos de moi </span>
                    <img src="/public/images/emojis/Glowing Star.png" alt="Glowing Star animated" width="35" height="35"/>
                </div>

                <div class="title-nav-item mb-1">
                    <span class="m-0 title-nav" id="title-nav-2">Début à mes 12 ans </span>
                    <img src="/public/images/emojis/Hammer and Wrench.png" alt="Hammer and Wrench animated" width="35" height="35"/>
                </div>

                <div class="title-nav-item mb-1">
                    <span class="m-0 title-nav" id="title-nav-3">La programmation </span>
                    <img src="/public/images/emojis/Rocket.png" alt="Rocket animated" width="35" height="35"/>
                </div>

                <div class="title-nav-item mb-1">
                    <span class="m-0 title-nav" id="title-nav-4">Le développement Web </span>
                    <img src="/public/images/emojis/Fire.png" alt="Fire animated" width="35" height="35"/>
                </div>

                <div class="title-nav-item mb-1">
                    <span class="m-0 title-nav" id="title-nav-5">Perfectionnement dans le Web </span>
                    <img src="/public/images/emojis/High Voltage.png" alt="High Voltage animated" width="35" height="35"/>
                </div>

                <div class="title-nav-item mb-1">
                    <span class="m-0 title-nav" id="title-nav-6">Expérience concrète </span>
                    <img src="/public/images/emojis/Briefcase.png" alt="Briefcase animated" width="35" height="35"/>
                </div>

            </div>


            <div class="content-pane col-lg-6 col-sm-12 d-flex">

                <div class="content-item active mb-5" id="content-1">
                    <div class="content-box">
                        <h3 class="mt-0 mb-3 title-nav-item active" id="title-nav-1">A propos de moi</h3>
                        <p class="m-0">Salut, moi c'est Mathys ! Depuis mon plus jeune âge je m'intéresse beaucoup à l'informatique ! <img src="/public/images/emojis/Beaming Face with Smiling Eyes.png" alt="Beaming Face with Smiling Eyes" witdth="30" height="30"/></p>
                    </div>
                </div>

                <div class="content-item next mb-5" id="content-2">
                    <div class="content-box">
                        <h3 class="mt-0 mb-3 title-nav-item" id="title-nav-2">Début à mes 12 ans</h3>
                        <p class="m-0">À 12 ans, j'ai commencé à réaliser des bannières et des logos pour YouTube <img src="/public/images/emojis/Face with Open Mouth.png" alt="Face with Open Mouth" width="30" height="30"/>, je me faisais de l’argent de poche, avec du Photoshop et de la modélisation 3D sur Cinéma 4D. <img src="/public/images/emojis/Paintbrush.png" alt="Paintbrush" width="30" height="30"/> Je maîtrisais aussi déjà les logiciels de montage comme Sony Vegas et par la suite Premiere pro pour réaliser des vidéos. <img src="/public/images/emojis/Clapper Board.png" alt="Clapper Board animated" width="30" height="30"/>
                    </div>
                </div>

                <div class="content-item hidden-bottom mb-5" id="content-3">
                    <div class="content-box">
                        <h3 class="mt-0 mb-3 title-nav-item" id="title-nav-3">La programmation</h3>
                        <p class="m-0">Au lycée, j'ai découvert pas mal de nouveau domaine et notamment des langages de programmation <img src="/public/images/emojis/Memo.png" alt="Memo animated" width="30" height="30"/> grâce à mon bac STI2D, qui était très orienté numérique. <img src="/public/images/emojis/Star.png" alt="Star animated" width="30" height="30"/></p>
                    </div>
                </div>

                <div class="content-item hidden-bottom mb-5" id="content-4">
                    <div class="content-box">
                        <h3 class="mt-0 mb-3 title-nav-item" id="title-nav-4">Le développement Web</h3>
                        <p class="m-0">Ensuite, je me suis engagé sur 2 années de <b>BTS Système Numérique</b> (option Informatique et Réseaux), où j’ai vraiment touché à tous les domaines techniques notamment là où je me suis pris de passion pour le développement web. <img src="/public/images/emojis/Fire.png" alt="Fire animated" width="30" height="30"/> J’ai également appris à administrer un VPS/Serveur Web Linux <img src="/public/images/emojis/File Cabinet.png" alt="File Cabinet animated" width="30" height="30"/> durant ma formation.</p>
                    </div>
                </div>

                <div class="content-item hidden-bottom mb-5" id="content-5">
                    <div class="content-box">
                        <h3 class="mt-0 mb-3 title-nav-item" id="title-nav-5">Perfectionnement dans le Web</h3>
                        <p class="m-0">J’ai fait une 3ᵉ année en Licence Pro <img src="/public/images/emojis/Shooting Star.png" alt="Shooting Star animated" width="30" height="30"/> des <b>métiers du numérique en conception, rédaction et réalisation Web</b>, dans laquelle j’ai découvert l’ensemble des métiers autours des sites web et particulièrement WordPress. <img src="/public/images/emojis/Laptop.png" alt="Laptop animated" width="30" height="30"/> À la fin de l’année, on a pu réaliser en groupe un projet réel et complet de A à Z. <img src="/public/images/emojis/Rocket.png" alt="Rocket animated" width="30" height="30"/> </p>
                    </div>
                </div>

                <div class="content-item hidden-bottom mb-5" id="content-6">
                    <div class="content-box">
                        <h3 class="mt-0 mb-3 title-nav-item" id="title-nav-6">Expérience concrète</h3>
                        <p class="m-0">Suite à ma licence, j’ai réalisé un stage de 3 mois au sein d’une Agence Web <img src="/public/images/emojis/Briefcase.png" alt="Briefcase animated" width="30" height="30"/>, dans laquelle j’ai réalisé 4 sites Wordpress pour des entreprises, où j'ai beaucoup appris et pu mettre en pratique ces compétences. <img src="/public/images/emojis/Sparkles.png" alt="Sparkles animated" width="30" height="30"/></p>
                    </div>
                </div>
                
            </div>

        </div>
    </div>
</section>

<section class="skills-section black-background">
    <div class="container-fluid text-center">
        <h2 class="mb-5">Compétences</h2>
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

<section class="site-section white-background m-0">
    <div class="container-fluid">
        <div class="row">

            <div class="text-center d-flex about-illustration-container col-lg-4 col-sm-12">
                <img class="img-fluid m-auto icono-img" src="/public/images/icono.png" alt="">
            </div>
            
            <div class="col-lg-8 col-sm-12 ps-lg-5 m-auto" data-aos="fade-left">
                <h2 class="about-title mb-4">Qu'est ce que MathysDev.fr ?</h2>
                <p class="">Mathysdev.fr <img src="/public/images/emojis/Globe with Meridians.png" alt="Globe with Meridians animated" width="20" height="20"/> est mon Serveur Privé Virtuel (VPS) où plutôt un serveur Linux dédié à mes projets. Ici, j’y concentre mes projets en développement et conception Web, ainsi que les travaux que j’ai pu mener dans un cadre professionnel.<img src="/public/images/emojis/Laptop.png" alt="Laptop animated" width="20" height="20"/></p>
            </div>

    </div>
</div>
<!--
<section class="about-section white-background m-0">
    <div class="container-fluid">
        <div class="row">

            <div class="text-center d-flex about-illustration-container col-lg-6 col-sm-12">
                <img class="logo-website img-fluid" src="/public/images/portfolio/logo-white.png" alt="">
            </div>
            
            <div class="text-end col-lg-6 col-sm-12" data-aos="fade-left">
                <h2 class="about-title mb-5">Qu'est ce que MathysDev.fr ?</h2>
                <p class="mb-5">Mathysdev.fr <img src="/public/images/emojis/Globe with Meridians.png" alt="Globe with Meridians animated" width="25" height="25"/> est mon VPS ou plutôt mon site personnel dédié à mes projets. Ici, j'y concentre mes projets de développpement et de conception web afin de les partager, recevoir des avis et montrer ce dont je suis capable à mes débuts. Je suis donc un développeur et concepteur amateur passionné par la création de sites internet et d'applications web. <img src="/public/images/emojis/Laptop.png" alt="Laptop animated" width="25" height="25"/></p>
            </div>

        </div>
    </div>
</section>
-->
<?php
    $content = ob_get_clean();
    require 'template.php';