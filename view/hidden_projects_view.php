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

    // Initialisation des variables des délais
    $delayStart = 300;
    $delayIncrement = 200;
    // si taille d'écran > 768px alors $projectsPerRow = 3;
    if (isset($_SESSION['screenWidth']) && $_SESSION['screenWidth'] < 768) {
        $projectsPerRow = 1;
    } else {
        $projectsPerRow = 3;
    }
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
        <h1 class="page-title">Mon autre univers</h1>
        <span class="subtitle">Photoshop, créations audiovisuelles et autres projets que j'ai <br>réalisé par passion de mon enfance à aujourd'hui.</span>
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
                    "title" => "Montage de mon premier PC",
                    "image" => "pc_build_thumb.webp",
                    "link" => "",
                    "year-tag" => "2024",
                    "tag" => "Travail personnel",
                    "bonus_tag" => "Page projet détaillée"
                ],
                [
                    "title" => "La 1ère Compagnie d'Arc du Dauphiné Grenoble",
                    "image" => "cie_arc_thumb.webp",
                    "link" => "projets-caches/compagnie-arc-grenoble",
                    "year-tag" => "2024",
                    "tag" => "Travail scolaire",
                    "bonus_tag" => "Page projet détaillée"
                ],
                [
                    "title" => "Sound Re-Design - Jujutsu Kaisen (Anime)",
                    "image" => "sound_re_design_jjk_thumb.webp",
                    "link" => "",
                    "year-tag" => "2024",
                    "tag" => "Travail personnel"
                ],
                [
                    "title" => "TikTok - Tour de ma Licence Pro des Métiers du Numérique",
                    "image" => "webmarketing_thumb.webp",
                    "link" => "",
                    "year-tag" => "2024",
                    "tag" => "Travail scolaire"
                ],
                [
                    "title" => "Trailer film Espagnol - Al Filo del Abismo",
                    "image" => "trailer_espagnol_thumb.webp",
                    "link" => "projets-caches/trailer-espagnol",
                    "year-tag" => "2020",
                    "tag" => "Travail scolaire",
                    "bonus_tag" => "Page projet détaillée"
                ],
            ];
        ?>

        <h3 class="project-list-title">Projets audiovisuel</h3>
        <div class="projects-list">
            <?php
                foreach ($projects as $index => $project) :
                // Calculer le delay en fonction de l'index
                $delay = $delayStart + ($index % $projectsPerRow) * $delayIncrement;
            ?>
                <div class="project-card" data-aos="zoom-in-up" data-aos-delay="<?= $delay; ?>">
                    <div class="project-card-img">
                        <a href="<?= $project['link'] ?>">
                            <img src="/public/images/hiddenProjects/<?= $project['image'] ?>" alt="Image du projet <?= $project['title'] ?>">
                        </a>
                    </div>
                    <div class="mt-4 project-card-content">
                        <a class="" href="<?= $project['link'] ?>">
                            <h4 class="project-title"><?= $project['title'] ?></h4>
                            <div class="arrow-link">
                                <!-- A FAIRE -->
                            </div>
                        </a>
                        <p class="project-year-tag"><?= $project['year-tag'] ?></p>
                        <div class="d-flex">
                            <span class="project-tag"><?= $project['tag'] ?></span>
                            <?php if (isset($project['bonus_tag'])) :
                                echo '<span class="project-bonus-tag">' . $project['bonus_tag'] . '</span>';
                            endif; ?>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>



        <?php
            // Tableau des projets existants
            $projects = [
                [
                    "title" => "Wallpaper - Sword Art Online Design",
                    "image" => "sao_wallpaper_thumb.webp",
                    "link" => "",
                    "year-tag" => "2024",
                    "tag" => "Travail personnel"
                ],
                [
                    "title" => "Bannière YouTube dans le style Print Stream",
                    "image" => "new_banner_yt_thumb.webp",
                    "link" => "",
                    "year-tag" => "2024",
                    "tag" => "Travail personnel"
                ],
                [
                    "title" => "Bannière YouTube test dans le style Minecraft",
                    "image" => "izway_banner_thumb.webp",
                    "link" => "",
                    "year-tag" => "2024",
                    "tag" => "Travail personnel"
                ],
                [
                    "title" => "Affiche pour le diplôme Universitaire de mon école",
                    "image" => "affiche_du_thumb.webp",
                    "link" => "",
                    "year-tag" => "2024",
                    "tag" => "Travail scolaire"
                ],
                [
                    "title" => "Publicité / article dans le style des années 60 - Travail Anglais",
                    "image" => "english_ads_thumb.webp",
                    "link" => "",
                    "year-tag" => "2023",
                    "tag" => "Travail scolaire"
                ],
                [
                    "title" => "Bannière YouTube de test dans le style Minecraft",
                    "image" => "mc_new_gen_banner_thumb.webp",
                    "link" => "",
                    "year-tag" => "2022",
                    "tag" => "Travail personnel"
                ],
                [
                    "title" => "Bannière YouTube pour une chaîe d'AMV d'animes",
                    "image" => "haikyuu_banner_thumb.webp",
                    "link" => "",
                    "year-tag" => "2022",
                    "tag" => "Travail personnel"
                ],
                [
                    "title" => "Header pour Twitter",
                    "image" => "header_Twitter_thumb.webp",
                    "link" => "",
                    "year-tag" => "2022",
                    "tag" => "Travail personnel"
                ]
            ];
        ?>

        <h3 class="project-list-title">Réalisés sur Photoshop</h3>
        <div class="projects-list">
            <?php
                foreach ($projects as $index => $project) :
                // Calculer le delay en fonction de l'index
                $delay = $delayStart + ($index % $projectsPerRow) * $delayIncrement;
            ?>
                <div class="project-card" data-aos="zoom-in-up" data-aos-delay="<?= $delay; ?>">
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
                        <div class="d-flex">
                            <span class="project-tag"><?= $project['tag'] ?></span>
                            <?php if (isset($project['bonus_tag'])) :
                                echo '<span class="project-bonus-tag">' . $project['bonus_tag'] . '</span>';
                            endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <h3 class="project-list-title">Modélisation en 3D</h3>
        <h3 class="project-list-title">Dessins numériques</h3>
        <h3 class="project-list-title">Autres projets divers</h3>



    </div>
</section>

<?php
    $content = ob_get_clean();
    require 'template.php';