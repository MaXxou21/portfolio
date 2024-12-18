<?php
    $title = 'Mes Projets Cachés - MathysDev.fr';
    $css_main_var = 'hidden_projects.css';
    $css_includes_var = 'includes.css';
    $article_var = 'hiddenProjects';
    $aos_var = 'aos.min.js';
    $js_var = 'includes.js';
    $js_var_2 = 'cursor.js';
    $js_var_3 = 'scrollToTop.js';
    ob_start();
?>

<div class="custom-cursor"></div>

<a class="scroll-to-top-btn" id="scroll-to-top" href="#top-section">
    <div class="scroll-to-top-bar">
        <div class="scroll-track" id="scroll-track"></div>
    </div>
    <div class="scroll-to-top-holder">Retour en haut</div>
</a>

<ul class="social-link-container" id="social-link-container">
    <li>
        <div class="separation-line"></div>
    </li>
    <li class="social-link-item">
        <a href="https://www.linkedin.com/in/mathys-gadaud/" target="_blank" class="social-link">
            <i class="fi fi-brands-linkedin"></i>
        </a>
    </li>
    <li class="social-link-item">
        <a href="https://www.patreon.com/Maxifull" target="_blank" class="social-link">
            <i class="fi fi-brands-patreon"></i>
        </a>
    </li>
    <li class="social-link-item">
        <a href="https://www.discord.com/invite/bsfTC9EVAx" target="_blank" class="social-link">
            <i class="fi fi-brands-discord"></i>
        </a>
    </li>
    <li class="social-link-item">
        <a href="https://www.tiktok.com/@maxifullfx" target="_blank" class="social-link">
            <i class="fi fi-brands-tik-tok"></i>
        </a>
    </li>
    <li class="social-link-item">
        <a href="https://www.twitch.tv/maxifullfx" target="_blank" class="social-link">
            <i class="fi fi-brands-twitch"></i>
        </a>
    </li>
    <li class="social-link-item">
        <a href="https://www.youtube.com/@maxifull" target="_blank" class="social-link">
            <i class="fi fi-brands-youtube"></i>
        </a>
    </li>
    <li class="social-text">
        <div>Mes réseaux</div>
    </li>
</ul>




<section class="title-hero-section d-flex overflow-hidden black-section m-0" id="top-section">
    <div class="text-container m-auto text-center">
        <h1 class="page-title mb-5">Mon autre univers</h1>
        <span class="subtitle">Photoshop, créations audiovisuelles et autres projets que j'ai <br>réalisé par passion au cours de ma vie</span>
    </div>
    <!--<div id="scroll-to-content" title="Descendre au contenu">
	</div>-->
    <video class="video-bg" autoplay muted loop>
        <source src="/public/videos/animated_black__bg.mp4" type="video/mp4">
    </video>
</section>




<section class="projects-section white-section d-flex m-0 position-relative">
    <div class="m-auto inner-container">
        <h2 class="project-section-title mb-5 text-center">Mes projets perso cachés</h2>
        <img class="illustration-projects-section" src="/public/images/hiddenProjects/hidden_projects.png" alt="Mes projets perso cachés">
        
        <?php
            // Tableau des projets existants
            $projects = [
                [
                    "title" => "Adzif - Déco",
                    "image" => "sample_thumb.png",
                    "link" => "decouvrir/projet/lumensoft",
                    "year-tag" => "2019"
                ],
                [
                    "title" => "Adzif - Déco",
                    "image" => "sample_thumb.png",
                    "link" => "decouvrir/projet/lumensoft",
                    "year-tag" => "2019"
                ],
                [
                    "title" => "Adzif - Déco",
                    "image" => "sample_thumb.png",
                    "link" => "decouvrir/projet/lumensoft",
                    "year-tag" => "2019"
                ]
            ];
        ?>

        <h3 class="project-list-title">Projets audiovisuel</h3>
        <div class="projects-list">
            <?php $delay = 100; foreach ($projects as $project) : ?>
                <div class="project-card" data-aos="zoom-in-up" data-aos-delay="<?php $delay += 200; echo $delay; ?>">
                    <div class="project-card-img">
                        <a href="<?= $project['link'] ?>">
                            <img src="/public/images/hiddenProjects/<?= $project['image'] ?>" alt="Image du projet <?= $project['title'] ?>">
                        </a>
                    </div>
                    <div class="mt-4 project-card-content">
                        <a class="" href="<?= $project['link'] ?>">
                            <h4 class="project-title"><?= $project['title'] ?></h4>
                        </a>
                        <p class="project-year-tag"><?= $project['year-tag'] ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>



        <?php
            // Tableau des projets existants
            $projects = [
                [
                    "title" => "Adzif - Déco",
                    "image" => "sample_thumb.png",
                    "link" => "decouvrir/projet/lumensoft",
                    "year-tag" => "2019"
                ],
                [
                    "title" => "Adzif - Déco",
                    "image" => "sample_thumb.png",
                    "link" => "decouvrir/projet/lumensoft",
                    "year-tag" => "2019"
                ],
                [
                    "title" => "Adzif - Déco",
                    "image" => "sample_thumb.png",
                    "link" => "decouvrir/projet/lumensoft",
                    "year-tag" => "2019"

                ],
                [
                    "title" => "Adzif - Déco",
                    "image" => "sample_thumb.png",
                    "link" => "decouvrir/projet/lumensoft",
                    "year-tag" => "2019"
                ],
                [
                    "title" => "Adzif - Déco",
                    "image" => "sample_thumb.png",
                    "link" => "decouvrir/projet/lumensoft",
                    "year-tag" => "2019"
                ],
                [
                    "title" => "Adzif - Déco",
                    "image" => "sample_thumb.png",
                    "link" => "decouvrir/projet/lumensoft",
                    "year-tag" => "2019"
                ]
            ];
        ?>

        <h3 class="project-list-title">Réalisés sur Photoshop</h3>
        <div class="projects-list">
            <?php
            $delay = 100;
            foreach ($projects as $project) :
            ?>
                <div class="project-card" data-aos="zoom-in-up" data-aos-delay="<?php $delay += 200; echo $delay; ?>">
                    <div class="project-card-img">
                        <a href="<?= $project['link'] ?>">
                            <img src="/public/images/hiddenProjects/<?= $project['image'] ?>" alt="Image du projet <?= $project['title'] ?>">
                        </a>
                    </div>
                    <div class="mt-4 project-card-content">
                        <a class="" href="<?= $project['link'] ?>">
                            <h4 class="project-title"><?= $project['title'] ?></h4>
                        </a>
                        <p class="project-year-tag"><?= $project['year-tag'] ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>



    </div>
</section>

<?php
    $content = ob_get_clean();
    require 'template.php';