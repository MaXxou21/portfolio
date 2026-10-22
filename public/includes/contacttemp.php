<?php
// script for /view/contact_page_view.php
// if the form has been submitted

if (isset($_POST['submit'])) {
    /*
    echo "test2";
    // get the form data
    $username = $_POST['username'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    // check if the username field is empty
    if (empty($username)) {
        $error = "username is required";
    }
    // check if the email field is empty
    if (empty($email)) {
        $error = "Email is required";
    }
    // check if the message field is empty
    if (empty($message)) {
        $error = "Message is required";
    }

    // if there are no errors
    if (empty($error)) {
        // send the email
        $to = "gadaud.mathys.lgm@gmail.com";
        $subject = "Contact Form Submission";
        $body = "";
        $body .= "From: " .$username;
        $body .= "Email: " .$email;
        $body .= "Message: " .$message;

        // send the email
        mail($to, $subject, $body);

        // set success message
        $success = "Message envoyé, Merci de m'avoir contacté !";
        }
    }*/


    // Récupérer les données du formulaire
    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);

    // Vérifier que toutes les données sont valides
    if ($username && $email && $message) {
        // Construire le corps du message
        $body = "Nom : " . $username . "\n";
        $body .= "E-mail : " . $email . "\n";
        $body .= "Message :\n" . $message;

        // Envoyer l'e-mail
        $to = $email;
        $subject = 'Nouveau message du formulaire de contact';
        $from = 'postmaster@mtsgdmaxxou.fr';
        $copie = 'postmaster@mtsgdmaxxou.fr';
        $copie_cachee = 'postmaster@mtsgdmaxxou.fr';

        $headers  = 'MIME-Version: 1.0' . "\r\n";
        $headers .= 'Content-type:text/plain;charset=UTF-8' . "\r\n";
        $headers .= 'From: "Nom_de_expediteur" <'.$from.'>'."\r\n";
        $headers .= 'Reply-To: '.$email."\r\n";
        $headers .= 'Cc: '.$copie."\r\n";
        $headers .= 'Bcc: '.$copie_cachee."\r\n";

        echo $to . "<br>";
        echo $subject . "<br>";
        echo $body . "<br>";
        echo $headers . "<br>";
        if (mail($to, $subject, $body, $headers)) {
            $success = "Message envoyé, Merci de m'avoir contacté !";
        } else {
            $error = "Une erreur est survenue lors de l'envoi du message.";
        }
    } else {
        echo 'Veuillez remplir tous les champs du formulaire.';
        $error = "Veuillez remplir tous les champs du formulaire.";
    }
}