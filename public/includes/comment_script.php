<?php 
// on vérifie si le formulaire a été soumis
if(isset($_POST['submit'])){
    // on vérifie si le champ "username" n'est pas vide
    if(!empty($_POST['username'])){
        // on vérifie si le champ "comment" n'est pas vide
        if(!empty($_POST['comment'])){
            // on se connecte à la base de données
            include_once 'config/database.php';
            $database = new Database("portfolio_database");
            $db = $database->get_connection();
            // on inclut les classes Comments et Likes
            include_once 'classes/comments.php';
            // on instancie les classes Comments et Likes
            $comments = new Comments($db);
            // on attribue les valeurs aux propriétés de l'objet Comments
            $comments->id_project = $_POST['id_project'];
            $comments->id_image = rand(1, 13);
            $comments->username = $_POST['username'];
            $comments->comment = $_POST['comment'];
            // on exécute la méthode insert_comment() de l'objet Comments
            if($comments->insert_comment()){
                // on redirige l'utilisateur vers la page sneakersboutique_project.php
                $success = "Commentaire envoyé, Merci de m'avoir laissé un commentaire !";
            }else{
                $error = "Une erreur est survenue lors de l'envoi du commentaire.";
            }
        }else{
            $error = "Veuillez écrire un commentaire.";
        }
    }else{
        $error = "Veuillez remplir un nom d'utilisateur.";
    }
}