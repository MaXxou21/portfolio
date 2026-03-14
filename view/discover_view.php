<?php
    $title = 'Découvrir - MathysDev.fr';
    $css_main_var = 'discover.css';
    $css_includes_var = 'includes.css';
    $article_var = 'discover';
    $js_var = 'includes.js';
    $js_var_2 = 'cursor.js';
    ob_start();
?>

<div class="custom-cursor"></div>

<section class="hero-title black-background m-0">
    <div class="container">
        <h1 class="mb-4">Découvrez mes projets</h1>
        <p>AI design, conception et développement web.</p>
    </div>
</section>

<?php
// Tableau des projets existants
$projects = [
    [
        "title" => "Nuketown Zombies Minecraft Project",
        "image" => "logo_nzproject",
        "description" => "NZProject est le site vitrine d'une re-construction de la célèbre carte Nuketown Zombies, dans Minecraft et fonctionnelle !",
        "emoji1" => "Video Game",
        "emoji2" => "Joystick",
        "link" => "decouvrir/projet/nzproject"
    ],
    [
        "title" => "Adzif - Déco",
        "image" => "logo_adzifdeco",
        "description" => "Site vitrine d'une agence de signalétique, enseigne, marquage adhésif.",
        "emoji1" => "Round Pushpin",
        "emoji2" => "Couch and Lamp",
        "link" => "decouvrir/projet/adzif-deco"
    ],
    [
        "title" => "DJ Mariage Grenoble",
        "image" => "logo_djmariagegrenoble",
        "description" => "Site vitrine de prestation de DJ pour mariage.",
        "emoji1" => "DVD",
        "emoji2" => "Ring",
        "link" => "decouvrir/projet/dj-mariage-grenoble"
    ],
    [
        "title" => "DJ Entreprise Grenoble",
        "image" => "logo_djentreprisegrenoble",
        "description" => "Site vitrine de prestation de DJ pour évenements d'entreprise.",
        "emoji1" => "DVD",
        "emoji2" => "Briefcase",
        "link" => "decouvrir/projet/dj-entreprise-grenoble"
    ],
    [
        "title" => "DJ Pixa-Event - DJ & Événementiel",
        "image" => "logo_djpixaevent",
        "description" => "Site vitrine de prestation de DJ principal.",
        "emoji1" => "DVD",
        "emoji2" => "Gem Stone",
        "link" => "decouvrir/projet/pixaevent"
    ],
    [
        "title" => "Lumensoft - Matériel airsoft & services d'entretien",
        "image" => "logo_lumensoft",
        "description" => "E-commerce de vente de répliques d'airsoft, de pièces détachés d'upgrade et de customs. Service de nettoyage, d'entretien et de location de répliques.",
        "emoji1" => "Military Helmet",
        "emoji2" => "Hammer and Wrench",
        "link" => "decouvrir/projet/lumensoft"
    ],
    [
        "title" => "Licence professionnelle Métiers du Numérique",
        "image" => "logo_lpro",
        "description" => "Le projet de ma licence professionnelle Métiers du Numérique à l'Université Grenoble Alpes.",
        "emoji1" => "Graduation Cap",
        "emoji2" => "Technologist Light Skin Tone",
        "link" => "decouvrir/projet/lpro"
    ],
    [
        "title" => "E-Material Gaming",
        "image" => "logo_ematerialgaming",
        "description" => "E-Material Gaming est un projet de site e-commerce fictif de vente de matériel gaming, réalisé dans le cadre d'un TP en E-commerce.",
        "emoji1" => "Desktop Computer",
        "emoji2" => "Alien Monster",
        "link" => "decouvrir/projet/e-material-gaming"
    ],
    [
        "title" => "Rocket League Winter Tournament",
        "image" => "logo_rl_tournament",
        "description" => "RL WT est le site référant d'un petit tournoi sur le jeu Rocket League (jeu compétitif) organisé et déroulé pendant les vacances d'hiver.",
        "emoji1" => "Christmas Tree",
        "emoji2" => "Trophy",
        "link" => "decouvrir/projet/rl-winter-tournament"
    ],
    [
        "title" => "WordPress - Sneakers Boutique",
        "image" => "logo_wp_sneakers_boutique",
        "description" => "WP - Sneakers Boutique est une reprise construite avec le CMS WordPress, du premier site Sneakers Boutique FR développé en PHP.",
        "emoji1" => "Running Shoe",
        "emoji2" => "Sparkles",
        "link" => "decouvrir/projet/wp-sneakers-boutique"
    ],
    [
        "title" => "NightFocus - La plateforme de partage photographique",
        "image" => "logo_nightfocus",
        "description" => "Projet en cours de réalisation...",
        "emoji1" => "Camera with Flash",
        "emoji2" => "Glowing Star",
        "link" => "decouvrir/projet/nightfocus"
    ],
    [
        "title" => "SUMEXP - Supervision Unités de Mélange EXpérimentale Pharma",
        "image" => "sumexp-illustration",
        "description" => "SUMEXP est un projet d’étude en BTS Informatique. Ce site a pour but d’automatiser une production de mélange chimique au sein d’une usine.",
        "emoji1" => "Alembic",
        "emoji2" => "Gear",
        "link" => "decouvrir/projet/sumexp"
    ],
    [
        "title" => "Sneakers Boutique FR",
        "image" => "sneakers-illustration",
        "description" => "Sneakers Boutique FR est un site de vente de sneakers fictif. Ce site n’est pas destiné à la vente réelle, mais à l'apprentissage de la gestion de produits d'une boutique en ligne utilisant une base de données.",
        "emoji1" => "Running Shoe",
        "emoji2" => "Glowing Star",
        "link" => "decouvrir/projet/sneakers-boutique-fr"
    ],
    [
        "title" => "Projet à venir...",
        "image" => "coming-soon",
        "description" => "Projet à venir ou en cours de réalisation."
    ]
];

// Afficher les projets en deux colonnes

// On compte le nombre de projet
$nbProjects = count($projects);
// On divise le nombre de projet par 2 pour avoir le nombre de projet par colonne
$nbProjectsPerColumn = $nbProjects / 2;
// On arrondi le nombre de projet par colonne
$nbProjectsPerColumn = ceil($nbProjectsPerColumn);
// On initialise les deux colonnes
$column1 = [];
$column2 = [];
// On remplit les deux colonnes en sautant un projet sur deux
for ($i = 0; $i < $nbProjects; $i++) {
    if ($i % 2 == 0) {
        $column1[] = $projects[$i];
    } else {
        $column2[] = $projects[$i];
    }
}

// On affiche les deux colonnes

?>

<section class="projects white-background m-0">
    <div class="container section-container">
        <div class="row">
            <div class="col-lg-6 col-sm-12 left-col">
                <?php foreach ($column1 as $project) { ?>
                    <div class="project-container w-100">
                        <div class="illustration-container mb-4">
                            <a href="<?php echo $project['link']; ?>">
                                <img class="discover-illustration" src="/public/images/portfolio/<?php echo $project['image']; ?>.jpg" alt="">
                            </a>
                        </div>
                        <a href="<?php echo $project['link']; ?>">
                            <h3 class="discover-title"><?php echo $project['title']; ?>
                                <?php if ($project['emoji1'] != "") { ?>
                                    <img src="/public/images/emojis/<?php echo $project['emoji1']; ?>.png" alt="Emoji <?php echo $project['emoji1']; ?>" width="40" height="40"/>
                                <?php } ?>
                                <?php if ($project['emoji2'] != "") { ?>
                                    <img src="/public/images/emojis/<?php echo $project['emoji2']; ?>.png" alt="Emoji <?php echo $project['emoji2']; ?>" width="40" height="40"/>
                                <?php } ?>
                            </h3>
                        </a>
                        <p class="discover-text"><?php echo $project['description']; ?></p>
                        <?php if (isset($project['link'])) { ?>
                            <a class="btn btn-light-blue btn-xl on-white-bg text-uppercase" href="<?php echo $project['link']; ?>">En savoir plus</a>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>

            <div class="col-lg-6 col-sm-12 right-col">
                <?php foreach ($column2 as $project) { ?>
                    <div class="project-container w-100">
                        <div class="illustration-container mb-4">
                            <a href="<?php echo $project['link']; ?>">
                                <img class="discover-illustration" src="/public/images/portfolio/<?php echo $project['image']; ?>.jpg" alt="image du projet <?php echo $project['image']; ?>">
                            </a>
                        </div>
                        <a href="<?php echo $project['link']; ?>">
                            <h3 class="discover-title"><?php echo $project['title']; ?>
                            <?php if ($project['emoji1'] != "") { ?>
                                <img src="/public/images/emojis/<?php echo $project['emoji1']; ?>.png" alt="Emoji <?php echo $project['emoji1']; ?>" width="40" height="40"/>
                            <?php } ?>
                            <?php if ($project['emoji2'] != "") { ?>
                                <img src="/public/images/emojis/<?php echo $project['emoji2']; ?>.png" alt="Emoji <?php echo $project['emoji2']; ?>" width="40" height="40"/>
                            <?php } ?>
                            </h3>
                        </a>
                        <p class="discover-text"><?php echo $project['description']; ?></p>
                        <?php if (isset($project['link'])) { ?>
                            <a class="btn btn-light-blue btn-xl on-white-bg text-uppercase" href="<?php echo $project['link']; ?>">En savoir plus</a>
                        <?php } ?>                        
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</section>



<?php
    $content = ob_get_clean();
    require 'template.php';