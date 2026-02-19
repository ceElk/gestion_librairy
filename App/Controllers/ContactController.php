<?php

namespace App\Controllers;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class ContactController extends Controller
{
    public function index()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Anti-spam (champ caché)
            if (!empty($_POST['website'])) {
                die('Spam détecté.');
            }

            $nom = trim($_POST['nom'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $message = trim($_POST['message'] ?? '');

            // Validation simple
            if (!$nom || !$email || !$message) {
                $error = "Veuillez remplir tous les champs.";
            }
            elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = "Adresse email invalide.";
            }
            else {

                try {

                    $mail = new PHPMailer(true);

                    // ================= SMTP =================
                    $mail->isSMTP();
                    $mail->Host       = 'smtp.gmail.com';
                    $mail->SMTPAuth   = true;
                    $mail->Username   = 'cecilia.elkrieff@gmail.com';
                    $mail->Password   = 'omiq thni mfcw sdqf'; // ← remplace ici
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port       = 587;

                    // ================= Email =================
                    $mail->setFrom('cecilia.elkrieff@gmail.com', 'Contact Bibliothèque');
                    $mail->addReplyTo($email, $nom);
                    $mail->addAddress('cecilia.elkrieff@gmail.com');

                    $mail->isHTML(false);

                    $mail->Subject = "Nouveau message - Bibliothèque Aurore";

                    $mail->Body =
                        "Nouveau message depuis le site :\n\n" .
                        "Nom : $nom\n" .
                        "Email : $email\n\n" .
                        "Message :\n$message";


                       /* $mail->SMTPDebug = 3;
$mail->Debugoutput = function($str, $level) {
    echo "<pre>DEBUG SMTP: $str</pre>";
};*/

                    $mail->send();

                    $success = "Message envoyé avec succès !";
                }
                catch (Exception $e) {
                    $error = "Erreur lors de l'envoi du message. Vérifiez la configuration SMTP.";
                }
            }
        }

        $this->render('contact/index', [
            'success' => $success ?? null,
            'error'   => $error ?? null,
            'title'   => 'Contact'
        ]);
    }
}
