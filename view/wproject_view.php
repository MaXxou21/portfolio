<?php
    $title = 'Projet - ' . $project["name"];
    $project_id = $project["id"];

    $css_main_var = 'project_view.css';
    $css_includes_var = 'includes.css';
    $article_var = 'project';
    $js_var = 'includes.js';
    $js_var_2 = 'cursor.js';
    $js_var_3 = 'likes_script.js';
    ob_start();
?>

<div class="d-none" id="id-project"><?= $project["id"] ?></div>

<div class="custom-cursor"></div>


<div id="modal" class="modal modal-outside">
    <div class="modal-content">

        <span class="previous-btn btn-faded cursor on-white-bg" onclick="plusSlides(-1)">
            <svg xmlns="http://www.w3.org/2000/svg" id="Isolation_Mode" data-name="Isolation Mode" viewBox="0 0 24 24" width="512" height="512"><path d="M16.041,24,6.534,14.48a3.507,3.507,0,0,1,0-4.948L16.052,0,18.17,2.121,8.652,11.652a.5.5,0,0,0,0,.707l9.506,9.52Z"/></svg>
        </span>

        <span class="next-btn btn-faded cursor on-white-bg" onclick="plusSlides(1)">
            <svg xmlns="http://www.w3.org/2000/svg" id="Isolation_Mode" data-name="Isolation Mode" viewBox="0 0 24 24" width="512" height="512"><path d="M8.127,24l9.507-9.52a3.507,3.507,0,0,0,0-4.948L8.116,0,6,2.121l9.518,9.531a.5.5,0,0,1,0,.707L6.01,21.879Z"/></svg>
        </span>

        <span class="close cursor btn-faded on-white-bg" onclick="closeModal()">&times;</span>
        <img id="modal-img-1" class="modal-img" src="/public/images/projects/<?= $project["illustration"] ?>.webp">
        <?php
        // Boucle pour afficher les images supplémentaires si elles existent
        for ($i = 2; $i <= 10; $i++) {
            $property = 'illustration_' . $i;
            if ($property == '1') {
                echo '<img id="modal-img-' . $i . '" class="modal-img" src="/public/images/projects/' . $project["illustration"] . '_' . $i . '.webp">';
            }
        }
        if ($project["illustrations_number"] > 1) {
                    // Boucle pour afficher les images supplémentaires si elles existent
                    for ($i = 2; $i <= $project["illustrations_number"]; $i++) {
                        echo '<img id="modal-img-' . $i . '" class="modal-img" src="/public/images/projects/' . $project["illustration"] . '_' . $i . '.webp">';
                    }
                }
        ?>

    </div>
    
</div>

<section class="hero-title black-background m-0">
    <div class="container">
        <div class="pb-4 overtitle"><?= $project["hero_overtitle"] ?></div>
        <p><?= $project["hero_text"] ?></p>
    </div>
</section>


<section class="project white-background m-0">
    <div class="project-container"> 

        <div class="left-col container-img">
            <div class="container-project-img">
                <a onclick="openModal()">
                    <img id="1" class="project-illustration" src="/public/images/projects/<?= $project["illustration"] ?>_mini.webp">
                </a>
            </div>

            <div class="container-second-img">
                <?php 
                if ($project["illustrations_number"] > 1) {
                    // Boucle pour afficher les images supplémentaires si elles existent
                    for ($i = 2; $i <= $project["illustrations_number"]; $i++) {
                        echo '<div class="container-project-img-secondary">
                                <a onclick="openModal()">
                                    <img id="' . $i . '" class="project-illustration-secondary" src="/public/images/projects/' . $project["illustration"] . '_' . $i . '_mini.webp">
                                </a>
                                </div>';
                    }
                }
                ?>
            </div>

            <div class="pt-4 first-informations text-start">
                <h3 class="i-title mt-2">Objectifs</h3>
                <p class="i-info info-text"><?= $project["objectives_text"] ?></p>
            </div>
        </div>

        <div class="container-text">
            <h1 class="project-title mb-4"><?= $project["name"] ?></h1>
            <p class="introduction mb-3"><?= $project["introduction"] ?></p>

            <span class="mb-3 badge year-badge text-bg-secondary"><?= $project["year"] ?></span>
            <span class="mb-5 badge project-status
                <?php if ($project["status"] == 'En cours') {
                    echo 'text-bg-warning';
                } elseif ($project["status"] == 'Terminé') {
                    echo 'text-bg-success';
                } elseif ($project["status"] == 'Arrêté') {
                    echo 'text-bg-danger';
                } ?>">
                <?= $project["status"] ?>
            </span>

            
            <div class="w-100 d-flex mb-3">
                <?php if (!empty($project["link"])) {
                    echo('<a class="btn-faded btn-visit btn-xl on-white-bg text-uppercase" href="https://' . $project["link"] . '" target="blank">Visiter le site</a>');
                } else {
                    echo('<button class="btn-faded btn-visit btn-xl on-white-bg text-uppercase" disabled>Lien indisponible</button>');
                } ?>
                
                <button id="like-btn" type="submit" class="btn-favorite" onclick="toggleLike(<?= $project_id ?>)">
                    <img class="favorite-heart favorite-heart-default" src="/public/images/icons/favorite_heart-1.png" alt="Favori">
                    <img class="favorite-heart favorite-heart-liked" src="/public/images/icons/favorite_heart-2.png" alt="Favori">
                </button>
            </div>
            <h5 class="mb-5"><b><span id="like-count"></span></b> utilisateurs ont aimé ce site</h5>
            

            <div class="informations">
                <h3 class="i-title mt-2">Caractéristiques techniques</h3>
                <ul class="i-info" id="technical_features_list">
                    <?= $project["technical_features"] ?>
                </ul>
            </div>

        </div>
    </div>  
</section>

<?php include 'projects_content/' . $project["content"]; ?>


<section class="hero-title black-background m-0">
    <div class="container">
        <h2 class="mb-5 text-center">Commentaires</h2>
        <div class="row pt-5">
            
            <div class="col-lg-6 col-sm-12">
                <div class="comment-container">
                    <?php if ($stmt_comments->rowCount() == 0) {
                        echo '<div class="comment">
                            <p class="comment-text">Aucun commentaire pour le moment !</p>
                        </div>';
                    } else {
                    
                        while ($row = $stmt_comments->fetch(PDO::FETCH_ASSOC)){
                            extract($row);
                        ?>
                            <div class="comment">
                                <div class="comment-author d-flex">
                                    <img class="comment-author-img" src="/public/images/profiles/<?= $id_image ?>.png">
                                    <div class="comment-author-name d-flex">
                                        <h4 class="mb-0 "><?= $username ?></h4>
                                        <p class="mb-0 mt-0 ps-4 comment-date">Le <?= date('d/m/Y', strtotime($timestamp)) ?> à <?= date('H:i', strtotime($timestamp)) ?></p>
                                    </div>
                                </div>
                                <p class="comment-text"><?= $comment ?></p>
                            </div>
                        <?php
                        }
                    } ?>
                </div>
            </div>
            
            <div class="col-lg-6 col-sm-12 text-end">
                <form class="w-100 form-container faded-background" method="post" action="">
                    <!-- Input caché pour l'id de la page -->
                    <input type="hidden" name="id_project" value="<?= $id ?>">

                    <div class="input-container d-flex" id="input_username">
                        <img class="form-img" style="width: auto;height: 33px;" src="/public/images/icons/user-filled.png">
                        <div class="wave-group">
                            <input required="" type="text" name="username" class="input-form" id="username">
                            <span class="bar"></span>
                            <label class="label">
                                <?php $placeholder = array('P', 's', 'e', 'u', 'd', 'o');
                                for ($i = 0; $i < 6; $i++)
                                    echo '<span class="label-char" style="--index: '.$i.'">'.$placeholder[$i].'</span>';?>
                            </label>
                        </div>
                    </div>

                    <div class="form-group text-start">
                        <label for="comment">Commentaire</label>
                        <textarea class="textarea-form" id="comment" rows="3" name="comment"></textarea>
                    </div>

                    <input type="submit" name="submit" value="Envoyer" class="btn btn-light-blue btn-xl on-white-bg text-uppercase mt-4">

                    <?php
                    if (isset($error)) {
                        echo '<div class="alert alert-danger alert-db-request w-auto text-center" role="alert">' . $error . '</div>';
                    }
                    if (isset($success)) {
                        echo '<div class="alert alert-success alert-db-request w-auto text-center" role="alert">' . $success . '</div>';
                    }
                    ?>
                </form>
            </div>
        
        </div>
    </div>
</section>


<?php
    $content = ob_get_clean();
    require 'template.php';