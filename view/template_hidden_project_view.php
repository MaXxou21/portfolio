<?php
    $title = 'Mes Projets Cachés - MathysDev.fr';
    $css_main_var = 'hidden_project_view.css';
    $css_includes_var = 'includes.css';
    $article_var = 'hidden-project';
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


<?php
    // Affichage du projet sur la page
    if (isset($_GET['project'])) {
        $project = $_GET['project'];
        include 'view/hidden_projects/' . $project . '.php';
    } else {
        // rediriger vers la page de tous les projets
        header('Location: projets-caches');
    }
?>




<?php
    $content = ob_get_clean();
    require 'template.php';