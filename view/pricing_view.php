<?php
    $title = 'Prix - MathysDev.fr';
    $css_main_var = 'pricing.css';
    $css_includes_var = 'includes.css';
    $article_var = 'pricing';
    $js_var = 'includes.js';
    $js_var_2 = 'cursor.js';
    ob_start();
?>

<div class="custom-cursor"></div>

<section class="hero-title black-background m-0">
    <div class="container">
        <h1 class="mb-4">Découvrez mes prix</h1>
        <p>Portfolio, Vitrine, Boutique en ligne, ...</p>
    </div>
</section>

<section class="pricing-section white-background">
    <div class="container-fluid">
        <div class="row">

            <div class="m-auto col-lg-6 col-sm-12">
                
            </div>

            <div class="text-center order-last about-illustration-container col-lg-6 col-sm-12">

            </div>

        </div>
    </div>
</section>

<?php
    $content = ob_get_clean();
    require 'template.php';