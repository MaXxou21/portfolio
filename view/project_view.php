<?php
    $title = 'Projet - ' . $project_content->project_name;
    $css_main_var = 'project_view.css';
    $css_includes_var = 'includes.css';
    $article_var = 'project';
    $js_var = 'includes.js';
    $js_var_2 = 'cursor.js';
    $js_var_3 = 'likes_script.js';
    ob_start();
?>

<div class="d-none" id="id-project"><?= $project_content->id ?></div>

<div class="custom-cursor"></div>


<div id="modal" class="modal modal-outside">
    <div class="modal-content">

        <span class="previous-btn cursor on-white-bg" onclick="plusSlides(-1)">&lt;</span>
        <span class="next-btn cursor on-white-bg" onclick="plusSlides(1)">&gt;</span>

        <span class="close cursor btn-faded on-white-bg" onclick="closeModal()">&times;</span>
        <img id="modal-img-1" class="modal-img" src="/public/images/projects/<?= $project_content->project_illustration ?>.webp">
        <?php
        // Boucle pour afficher les images supplémentaires si elles existent
        for ($i = 2; $i <= 10; $i++) {
            $property = 'project_illustration_' . $i;
            if ($project_content->$property == '1') {
                echo '<img id="modal-img-' . $i . '" class="modal-img" src="/public/images/projects/' . $project_content->project_illustration . '_' . $i . '.webp">';
            }
        }
        ?>

    </div>
    
</div>

<section class="hero-title black-background m-0">
    <div class="container">
        <div class="pb-4 overtitle"><?= $project_content->hero_h2_title ?></div>
        <p><?= $project_content->hero_text ?></p>
    </div>
</section>


<section class="project white-background m-0">
    <div class="project-container"> 

        <div class="left-col container-img">
            <div class="container-project-img">
                <a onclick="openModal()">
                    <img id="1" class="project-illustration" src="/public/images/projects/<?= $project_content->project_illustration ?>_mini.webp">
                </a>
            </div>

            <div class="container-second-img">
                <?php 
                // Boucle pour afficher les images supplémentaires si elles existent
                for ($i = 2; $i <= 10; $i++) {
                    $property = 'project_illustration_' . $i;
                    if ($project_content->$property == '1') {
                        echo '<div class="container-project-img-secondary">
                                <a onclick="openModal()">
                                    <img id="' . $i . '" class="project-illustration-secondary" src="/public/images/projects/' . $project_content->project_illustration . '_' . $i . '_mini.webp">
                                </a>
                              </div>';
                    }
                }
                ?>
            </div>

            <div class="pt-4 first-informations text-start">
                <h3 class="i-title mt-2">Objectifs</h3>
                <p class="i-info info-text"><?= $project_content->objectives_text ?></p>
            </div>
        </div>

        <div class="container-text">
            <h1 class="project-tite mb-5"><?= $project_content->project_name ?></h1>
            <h2 class="fs-2 mb-3"><?= $project_content->project_introduction ?></h2>

            <span class="mb-5 badge project-status
                <?php if ($project_content->project_status == 'En cours') {
                    echo 'text-bg-warning';
                } elseif ($project_content->project_status == 'Terminé') {
                    echo 'text-bg-success';
                } elseif ($project_content->project_status == 'Arrêté') {
                    echo 'text-bg-danger';
                } ?>">
                <?= $project_content->project_status ?>
            </span>

            <div class="w-100 d-flex mb-3">
                <a class="btn-faded btn-visit btn-xl on-white-bg text-uppercase" href="https://<?= $project_content->project_link ?>" target="blank">Visiter le site</a>
                <button id="like-btn" type="submit" class="btn-favorite" onclick="toggleLike(<?= $project_content->id ?>)">
                    <img class="favorite-heart favorite-heart-default" src="/public/images/icons/favorite_heart-1.png" alt="Favori">
                    <img class="favorite-heart favorite-heart-liked" src="/public/images/icons/favorite_heart-2.png" alt="Favori">
                </button>
            </div>
            <h5 class="mb-5"><b><span id="like-count"></span></b> utilisateurs ont aimé ce site</h5>
            

            <div class="informations">
                <h3 class="i-title mt-2">Caractéristiques techniques</h3>
                <ul class="i-info" id="technical_features_list">
                    <?= $project_content->technical_features ?>
                </ul>
            </div>

        </div>
    </div>  
</section>

<section class="hero-section <?= $project_content->parallax_section_class ?>" id="hero-section">
    <div class="p-0 container-fluid hero position-relative">
        <div class="background-hero-wrapper">
            <img class="background-hero w-100" src="/public/images/websites/<?= $project_content->parallax_picture ?>">
        </div>

        <div class="hero-container position-absolute">
            <h2 class="hero-text-title pb-5">Description</h2>
            <div class="hero-text">
                <?= $project_content->description_text ?>
            </div>
        </div>
    </div>
</section>


<section class="hero-title black-background m-0">
    <div class="container">
        <h2 class="mb-5 text-center">Commentaires</h2>
        <div class="row pt-5">
            
            <div class="col-lg-6 col-sm-12">
                <div class="comment-container">
                    <?php while ($row = $stmt_comments->fetch(PDO::FETCH_ASSOC)){
                        extract($row); ?>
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
                    <?php } ?>
                </div>
            </div>
            
            <div class="col-lg-6 col-sm-12 text-end">
                <form class="w-100 form-container faded-background" method="post" action="">
                    <!-- Input caché pour l'id de la page -->
                    <input type="hidden" name="id_project" value="<?= $project_content->id ?>">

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