<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
        <meta name="description" content="Mathysdev.fr est mon portfolio personnel afin de présenter qui je suis et mon travail perso">
        <link rel="icon" type="image/png" sizes="64x64" href="/public/images/favicon.png">
        <title><?= $title ?></title>
        <!--============ Bootstrap ============ -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
        <!--============ CSS IMPORT ============-->
        <link rel="stylesheet" href="/public/css/<?= $css_main_var ?>"/>
        <link rel="stylesheet" href="/public/css/<?= $css_includes_var ?>"/>
        <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
        <link rel="stylesheet" href="/public/css/uicons-brands.css">
        <!--============ FONT LIST ============-->
        <link href='https://fonts.googleapis.com/css?family=Poppins' rel='stylesheet'>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">
    </head>

	<body class="background">
        <?php include("public/includes/menu.php"); ?>
        <article id="<?= $article_var ?>">
            <?= $content ?>
        </article>
        <?php include("public/includes/footer.php"); ?>
        <!--============ JQUERY IMPORT ============-->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
        <!--============ Bootstrap js ============-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN" crossorigin="anonymous"></script>
        <?php
        if (!$aos_var == ''){
            echo '<script src="/public/javascript/'.$aos_var.'" type="text/javascript"></script>';
            echo "<script>AOS.init();</script>";
        }
        if (!$js_var == '')
            echo '<script src="/public/javascript/'.$js_var.'" type="text/javascript"></script>';
        if (!$js_var_2 == '')
            echo '<script src="/public/javascript/'.$js_var_2.'" type="text/javascript"></script>';
        if (!$js_var_3 == '')
            echo '<script src="/public/javascript/'.$js_var_3.'" type="text/javascript"></script>';
        ?>
	</body>
</html>