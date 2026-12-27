<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../../vendor/autoload.php';

function sendEmail($toEmail, $toName, $subject, $body, $replyToEmail = null, $replyToName = null) {
    $mail = new PHPMailer(true);
    
    try {
        // Load email config
        $localConfigFile = __DIR__ . '/../config/mail_config.php';
        $fileConfig = file_exists($localConfigFile) ? require $localConfigFile : [];
        $mailConfig = [
            'smtp_host' => getenv('SMTP_HOST') ?: ($fileConfig['smtp_host'] ?? 'smtp.gmail.com'),
            'smtp_port' => (int) (getenv('SMTP_PORT') ?: ($fileConfig['smtp_port'] ?? 587)),
            'smtp_username' => getenv('SMTP_USERNAME') ?: ($fileConfig['smtp_username'] ?? ''),
            'smtp_password' => getenv('SMTP_PASSWORD') ?: ($fileConfig['smtp_password'] ?? ''),
            'from_email' => getenv('FROM_EMAIL') ?: ($fileConfig['from_email'] ?? ''),
            'from_name' => getenv('FROM_NAME') ?: ($fileConfig['from_name'] ?? '')
        ];

        $mail->isSMTP();
        $mail->Host       = $mailConfig['smtp_host'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $mailConfig['smtp_username'];    
        $mail->Password   = $mailConfig['smtp_password'];          
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = $mailConfig['smtp_port'];

        $mail->setFrom($mailConfig['from_email'], $mailConfig['from_name']); 
        $mail->addAddress($toEmail, $toName);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;

        if ($replyToEmail) {
            $mail->addReplyTo($replyToEmail, $replyToName ?? '');
        }
        
        $mail->send();
        
        return [
            'success' => true,
            'error' => false,
            'msg' => 'Email sent successfully'
        ];
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'error' => true,
            'msg' => 'Failed to send email: ' . $mail->ErrorInfo
        ];
    }
}

?>