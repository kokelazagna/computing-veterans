<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../../vendor/autoload.php';

function sendEmail($toEmail, $toName, $subject, $body, $replyToEmail = null, $replyToName = null) {
    // Prefer Resend's HTTPS API when configured (works on hosts that block SMTP, e.g. Railway).
    $resendApiKey = getenv('RESEND_API_KEY') ?: '';
    if ($resendApiKey !== '') {
        return sendEmailViaResend($resendApiKey, $toEmail, $toName, $subject, $body, $replyToEmail, $replyToName);
    }

    return sendEmailViaSmtp($toEmail, $toName, $subject, $body, $replyToEmail, $replyToName);
}

function sendEmailViaResend($apiKey, $toEmail, $toName, $subject, $body, $replyToEmail = null, $replyToName = null) {
    $fromEmail = getenv('RESEND_FROM_EMAIL') ?: (getenv('FROM_EMAIL') ?: 'onboarding@resend.dev');
    $fromName = getenv('FROM_NAME') ?: 'Computing Veterans';

    $payload = [
        'from' => $fromName . ' <' . $fromEmail . '>',
        'to' => [$toEmail],
        'subject' => $subject,
        'html' => $body,
    ];
    if ($replyToEmail) {
        $payload['reply_to'] = $replyToEmail;
    }

    $ch = curl_init('https://api.resend.com/emails');
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $apiKey,
        'Content-Type: application/json',
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    $caBundle = getenv('CURL_CA_BUNDLE') ?: ini_get('curl.cainfo');
    if (!$caBundle) {
        foreach (['/etc/ssl/certs/ca-certificates.crt', '/etc/pki/tls/certs/ca-bundle.crt'] as $p) {
            if (file_exists($p)) { $caBundle = $p; break; }
        }
    }
    if ($caBundle) {
        curl_setopt($ch, CURLOPT_CAINFO, $caBundle);
    }

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($response === false) {
        return [
            'success' => false,
            'error' => true,
            'msg' => 'Failed to send email: ' . $curlError
        ];
    }

    $decoded = json_decode($response, true);
    if ($httpCode >= 200 && $httpCode < 300 && !empty($decoded['id'])) {
        return [
            'success' => true,
            'error' => false,
            'msg' => 'Email sent successfully'
        ];
    }

    $msg = $decoded['message'] ?? ($decoded['error'] ?? 'Unknown error');
    return [
        'success' => false,
        'error' => true,
        'msg' => 'Failed to send email: ' . $msg
    ];
}

function sendEmailViaSmtp($toEmail, $toName, $subject, $body, $replyToEmail = null, $replyToName = null) {
    $mail = new PHPMailer(true);

    try {
        $localConfigFile = __DIR__ . '/../config/mail_config.php';
        $fileConfig = file_exists($localConfigFile) ? require $localConfigFile : [];
        $mailConfig = [
            'smtp_host' => getenv('SMTP_HOST') ?: ($fileConfig['smtp_host'] ?? 'smtp.gmail.com'),
            'smtp_port' => (int) (getenv('SMTP_PORT') ?: ($fileConfig['smtp_port'] ?? 587)),
            'smtp_username' => getenv('SMTP_USERNAME') ?: ($fileConfig['smtp_username'] ?? ''),
            'smtp_password' => str_replace(' ', '', (getenv('SMTP_PASSWORD') ?: ($fileConfig['smtp_password'] ?? ''))),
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
        $mail->Timeout    = 10;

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