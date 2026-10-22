<?php
    $title = 'Bienvenue - MathysDev.fr';
    $css_main_var = 'contact.css';
    $css_includes_var = 'includes.css';
    $article_var = 'index';
    $js_var = 'includes.js';
    $js_var_2 = 'cursor.js';
    ob_start();
?>

<div class="custom-cursor"></div>

<section class="hero-title black-background m-0">
    <div class="container">
        <h1 class="mb-4">Erreur 404</h1>
        <p>Page non trouvée</p>
    </div>
</section>

<section class="hero-title white-background m-0">
    <div class="text-center container">
        <h1 class="mb-4">Oups</h1>
        <p>Désolé, il semblerait que la page n'existe pas ou n'est pas encore disponible !</p>
        <a href="/accueil" class="btn btn-faded btn-xl on-white-bg text-uppercase mt-4">Retour à l'accueil</a>
    </div>
</section>

<?php
    $content = ob_get_clean();
    require 'template.php';

    