<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Envoie les e-mails du site avec PHPMailer.
 * Le serveur SMTP et l'expéditeur sont dans config/mail.ini.
 */
class Mailer {
    /**
     * Envoie un e-mail en texte simple.
     * Renvoie true si l'envoi a réussi, false sinon.
     */
    public function envoyer(string $email, string $nom, string $sujet, string $texte): bool {
        $fichier = __DIR__ . '/../../config/mail.ini';

        if (!file_exists($fichier)) {
            error_log('Mail non envoyé : config/mail.ini introuvable.');
            return false;
        }
        $config = parse_ini_file($fichier);

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = $config['host'];
            $mail->Port = filter_var($config['port'], FILTER_VALIDATE_INT);
            $mail->SMTPAuth = filter_var($config['authentication'], FILTER_VALIDATE_BOOLEAN);
            if ($mail->SMTPAuth) {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Username = $config['username'];
                $mail->Password = $config['password'];
            }
            $mail->CharSet = 'UTF-8';
            $mail->Encoding = 'base64';

            $mail->setFrom($config['from_email'], $config['from_name']);
            $mail->addAddress($email, $nom);

            $mail->Subject = $sujet;
            $mail->Body = $texte;

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log('Mail non envoyé : ' . $mail->ErrorInfo);
            return false;
        }
    }
}
