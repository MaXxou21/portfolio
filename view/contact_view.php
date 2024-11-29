<?php
    $title = 'Contact - MathysDev.fr';
    $css_main_var = 'contact.css';
    $css_includes_var = 'includes.css';
    $article_var = 'contact';
    $js_var = 'includes.js';
    $js_var_2 = 'cursor.js';
    ob_start();
?>

<div class="custom-cursor"></div>

<section class="hero-title grey-background m-0">
    <div class="container">
        <h1 class="mb-4">Me contacter</h1>
        <div class="container"></div>
        <p>Des questions, une requête, des idées, un problème <img src="/public/images/emojis/Exclamation Question Mark.png" alt="Exclamation Question Mark animated" width="25" height="25"/></p>
    </div>
</section>

<section class="contact black-background m-0">
    <div class="container">
        <div class="row">

            <div class="d-flex col-lg-6 col-sm-12">
                <form class="w-100 form-container faded-background" method="post" action="">

                    <div class="input-container d-flex" id="input_username">
                        <img class="form-img" style="width: auto;height: 33px;" src="/public/images/icons/user-filled.png" alt="Icon d'utilisateur de champ de formulaire">
                        <div class="wave-group">
                            <input required="" type="text" name="username" class="input-form" id="username">
                            <span class="bar"></span>
                            <label class="label" for="username">
                                <?php $placeholder = array('N', 'o', 'm', ' ', '/', ' ', 'P', 'r', 'é', 'n', 'o', 'm');
                                for ($i = 0; $i < sizeof($placeholder); $i++)
                                    echo '<span class="label-char" style="--index: '.$i.'">'.$placeholder[$i].'</span>';?>
                            </label>
                        </div>
                    </div>

                    <div class="input-container d-flex" id="input_email">
                        <img class="form-img" style="width: auto;height: 33px;" src="/public/images/icons/message-filled.png" alt="Icon d'e-mail de champ de formulaire">
                        <div class="wave-group">
                            <input required="" type="text" name="email" class="input-form" id="email">
                            <span class="bar"></span>
                            <label class="label" for="email">
                                <?php $placeholder = array('E', '-', 'm', 'a', 'i', 'l');
                                for ($i = 0; $i < sizeof($placeholder); $i++)
                                    echo '<span class="label-char" style="--index: '.$i.'">'.$placeholder[$i].'</span>';?>
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea class="textarea-form" id="message" rows="3" name="message"></textarea>
                    </div>

                    <input type="submit" name="submit" value="Envoyer" class="btn btn-light-blue btn-xl on-white-bg text-uppercase mt-4">

                </form>
            </div>

            <div class="d-flex col-lg-6 col-sm-12">
                <img class="logo-website img-fluid" src="/public/images/logo-black.png" alt="">
            </div>

        </div>

        <div class="alert-container d-flex text-center w-100">
            <?php
                if (isset($error)) {
                    echo '<div class="alert alert-danger mt-5" role="alert">' . $error . '</div>';
                }
                if (isset($success)) {
                    echo '<div class="alert alert-success mt-5" role="alert">' . $success . '</div>';
                }
            ?>
            <!-- <div class="alert alert-danger mt-5" role="alert">
                <strong>Attention !</strong> Le formulaire de contact n'est pas encore fonctionnel à 100%.
            </div> -->
        </div>

    </div>
</section>

<section class="hero-title white-background m-0">
    <div class="container">
        <h2 class="mb-4">Contacter plus rapidement ?</h2>
        <p>Rejoindre mon discord perso :</p>
        <a class="btn btn-faded btn-xl on-white-bg text-uppercase mt-2" href="#" target="_blank">Rejoindre</a>
        <!-- https://discord.gg/bsfTC9EVAx -->
    </div>
</section>

<?php
    $content = ob_get_clean();
    require 'template.php';