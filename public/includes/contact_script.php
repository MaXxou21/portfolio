<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;
//Load Composer's autoloader
require '../vendor/autoload.php';
$secrets = require __DIR__ . '/../../config/secrets.php';


/* mieux normalement : */
/* if ($_SERVER['REQUEST_METHOD'] === 'POST') { */

if (isset($_POST['submit'])) {
    // Récupérer les données du formulaire
    $username = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);
    // $valid_email = filter_var($email, FILTER_SANITIZE_EMAIL);
    $message = htmlspecialchars($_POST['message']);
    $bot_check = htmlspecialchars($_POST['lastname']);
    if (!empty($bot_check)) {
        die('Bot détecté. Soumission rejetée.');
    }
    $ip = $_SERVER['REMOTE_ADDR'];

    if (isset($_POST['recaptcha_token'])) {
        $recaptchaToken = $_POST['recaptcha_token'];
        $recaptchaSecret = $secrets['recaptcha_secret'];
        $recaptchaURL = 'https://www.google.com/recaptcha/api/siteverify';
    
        // Envoie la requête à l'API reCAPTCHA
        $response = file_get_contents($recaptchaURL . '?secret=' . $recaptchaSecret . '&response=' . $recaptchaToken);
        $responseKeys = json_decode($response, true);
    
        // Vérifie le score du reCAPTCHA
        if (!$responseKeys["success"] || $responseKeys["score"] < 0.8) {
            $error = "ReCAPTCHA non valide. Veuillez réessayer.";
            //die("ReCAPTCHA non valide. Veuillez réessayer.");
        } else {
            // Le reCAPTCHA est valide

            // Vérifier que toutes les données ne sont pas vides
            if ($username && $email && $message) {
                // On vérifie que le nom / prénom ne contient que des lettres et des espaces
                if (preg_match("/^[a-zA-Z-' ]*$/", $username)) {
                    // On vérifie que l'adresse e-mail est valide
                    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        // On vérifie que le message contient au moins 20 caractères
                        if (strlen($message) > 20) {
                            // on se connecte à la base de données
                            include_once 'config/database.php';
                            $database = new Database("portfolio_database");
                            $db = $database->get_connection();
                            // requete sql pour ajouter le message de contact dans la base de données
                            // OLD INJECTION $sql = "INSERT INTO contact_form_temp (username, email, message) VALUES ('$username', '$email', '$message')";
                            $sql = "INSERT INTO contact_form_temp (username, email, message) VALUES (?, ?, ?)";
                            // on exécute la requete sql
                            $stmt = $db->prepare($sql);
                            // OLD INJECTION $stmt->execute();
                            $stmt->execute([$username, $email, $message]);
                            
                            $success = "Message envoyé, Merci de m'avoir contacté !";

                            
                            //Create an instance; passing `true` enables exceptions
                            $mail = new PHPMailer(true);
                            try {
                                //Server settings
                                //$mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
                                $mail->isSMTP();                                            //Send using SMTP
                                $mail->Host       = 'ssl0.ovh.net';                         //Set the SMTP server to send through
                                $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
                                $mail->Username   = $secrets['smtp_user'];              //SMTP username
                                $mail->Password   = $secrets['smtp_password'];                 //SMTP password
                                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
                                $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

                                // Header
                                $mail->setFrom($secrets['smtp_user'], 'Mathys');
                                $mail->addAddress('mathys.gadaud@mathysdev.fr', 'Mathys');
                                // $mail->addAddress('ellen@example.com');               //Name is optional
                                $mail->addReplyTo(trim($email), $username);
                                // $mail->addCC('cc@example.com');
                                // $mail->addBCC('mathys.gadaud@mathysdev.fr');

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
                    
                            } catch (Exception $e) {
                                $error = "Le message n'a pas pu être envoyé suite à une erreur technique. Veuillez réessayer plus tard.";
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
    } else {
        $error = "ReCAPTCHA non soumis. Veuillez réessayer.";
        //die("ReCAPTCHA non soumis. Veuillez réessayer.");
    }

    
    
}