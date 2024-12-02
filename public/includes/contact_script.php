<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
//Load Composer's autoloader
require '../vendor/autoload.php';


/* mieux normalement : */
/* if ($_SERVER['REQUEST_METHOD'] === 'POST') { */

if (isset($_POST['submit'])) {
    // Récupérer les données du formulaire
    $username = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);
    //$valid_email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $valid_email = $_POST['email'];
    $message = htmlspecialchars($_POST['message']);
    /*$username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);*/

    /*
    $recaptchaResponse = $_POST['g-recaptcha-response'];
    $secretKey = '***SUPPRIME***';
    $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secretKey&response=$recaptchaResponse");
    $responseData = json_decode($response);
    if (!$responseData->success) {
        die('Captcha invalide, formulaire non envoyé.');
    }*/
    


    /*
    $recaptchaResponse = $_POST['g-recaptcha-response'];
    $secretKey = '***SUPPRIME***';

    // Envoyer une requête à l'API reCAPTCHA
    $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secretKey&response=$recaptchaResponse");
    $responseData = json_decode($response);

    if ($responseData->success && $responseData->score >= 0.5) {
        // Score suffisant, traiter le formulaire
        $error = "Formulaire envoyé avec succès.";
    } else {
        // Score trop bas ou erreur
        $error = "Échec du CAPTCHA. Veuillez réessayer.";
        die('Échec du CAPTCHA. Veuillez réessayer.');
    }*/

    if (isset($_POST['recaptcha_token'])) {
        $recaptchaToken = $_POST['recaptcha_token'];
        $recaptchaSecret = '***SUPPRIME***';
        $recaptchaURL = 'https://www.google.com/recaptcha/api/siteverify';
    
        // Envoie la requête à l'API reCAPTCHA
        $response = file_get_contents($recaptchaURL . '?secret=' . $recaptchaSecret . '&response=' . $recaptchaToken);
        $responseKeys = json_decode($response, true);
    
        // Vérifie le score du reCAPTCHA
        if (!$responseKeys["success"] || $responseKeys["score"] < 0.5) {
            die("ReCAPTCHA non valide. Veuillez réessayer.");
        }
    } else {
        $error = "ReCAPTCHA non soumis. Veuillez réessayer.";
        //die("ReCAPTCHA non soumis. Veuillez réessayer.");
    }

    
    // Vérifier que toutes les données ne sont pas vides
    if ($username && $valid_email && $message) {
        // On vérifie que le nom / prénom ne contient que des lettres et des espaces
        if (preg_match("/^[a-zA-Z-' ]*$/", $username)) {
            // On vérifie que l'adresse e-mail est valide
            if (filter_var($valid_email, FILTER_VALIDATE_EMAIL)) {
                // On vérifie que le message contient au moins 10 caractères
                if (strlen($message) > 10) {
                    // on se connecte à la base de données
                    include_once 'config/database.php';
                    $database = new Database("portfolio_database");
                    $db = $database->get_connection();
                    // requete sql pour ajouter le message de contact dans la base de données
                    $sql = "INSERT INTO contact_form_temp (username, email, message) VALUES ('$username', '$email', '$message')";
                    // on exécute la requete sql
                    $stmt = $db->prepare($sql);
                    $stmt->execute();
                    $success = "Message envoyé, Merci de m'avoir contacté !";

                    
                    //Create an instance; passing `true` enables exceptions
                    $mail = new PHPMailer(true);
                    try {
                        //Server settings
                        //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
                        $mail->isSMTP();                                            //Send using SMTP
                        $mail->Host       = 'ssl0.ovh.net';                         //Set the SMTP server to send through
                        $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
                        $mail->Username   = '*****';              //SMTP username
                        $mail->Password   = '***SUPPRIME***';                 //SMTP password
                        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
                        $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

                        // Header
                        $mail->setFrom('*****', 'Mathys');
                        $mail->addAddress(trim($valid_email), $username);
                        // $mail->addAddress('email', 'Test User');     //Add a recipient
                        // $mail->addAddress('ellen@example.com');               //Name is optional
                        $mail->addReplyTo('mathys.gadaud@mathysdev.fr', 'Mathys');
                        // $mail->addCC('cc@example.com');
                        $mail->addBCC('mathys.gadaud@mathysdev.fr');

                        //Attachments
                        // $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
                        // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

                        // Content
                        $mail->isHTML(true);                                  //Set email format to HTML
                        $mail->Subject = 'Mail automatique - Contact';
                        $mail->Body    ='<h1>Confirmation de réception</h1>
                                        <p>Super ! Il semblerait que j\'ai bien reçu votre message, merci d\'avoir pris contact avec moi ! Je vous répondrai dans les plus brefs délais.</p>
                                        <br>
                                        <p>
                                            Nom / Prénom : <b>'.$username.'</b>
                                            <br>
                                            E-mail : <b>'.$email.'</b>
                                        </p>
                                        <p>
                                            <b>Votre message :</b>
                                            <br>'.$message.'
                                        </p>
                                        <br>
                                        <p>Mathys</p>
                                        <img src="https://www.mathysdev.fr/public/images/logo-black-navbar.png" alt="Logo MathysDev.fr" style="width: 50px; height: auto;">
                                        <p><a href="https://www.mathysdev.fr">mathysdev.fr</a></p>';

                        $mail->AltBody =  'Super ! Il semblerait que j\'ai bien reçu votre message, je vais y répondre dans les plus brefs délais. Merci de m\'avoir contacté ! 
                                        Nom / Prénom saisi : ' . $username . '
                                        Votre e-mail est : ' . $email . '
                                        Votre message est : ' . $message . '';
                        // $mail->IsHTML(false);                                  //Préciser qu'il faut utiliser le texte brut
                        // $mail->MsgHTML($_POST["body"]);            //Forcer le contenu du body html pour ne pas avoir l'erreur "body is empty' même si on utilise l'email en contenu alternatif

                        $mail->send();
                        echo 'Message has been sent';
                    } catch (Exception $e) {
                        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                    }

                }else{
                    $error = "Votre message doit contenir au moins 10 caractères.";
                }
            }else{
                $error = "L'adresse e-mail n'est pas valide.";
            }
        }else{
            $error = "Seuls les lettres et les espaces sont autorisés dans le champ Nom / Prénom.";
        }
    }else{
        // Tous les champs ne sont pas remplis
        $error = "Veuillez remplir tous les champs du formulaire.";
    }
}