<?php
require_once __DIR__ . '/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/SMTP.php';
require_once __DIR__ . '/PHPMailer/Exception.php';
require_once __DIR__ . '/email_config.php';

$mail = new PHPMailer\PHPMailer\PHPMailer();
try {
    $mail->isSMTP();

    $mail->SMTPDebug = 2; // Enable verbose debug output
    $mail->Host = $EMAIL_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = $EMAIL_USERNAME;
    $mail->Password = $EMAIL_PASSWORD;
    $mail->Port = 2525; // Try Mailtrap alternative port
    $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;

    $mail->setFrom($EMAIL_FROM, $EMAIL_FROM_NAME);
    $mail->addAddress('test@smartpark.local'); // test recipient
    $mail->isHTML(false);
    $mail->Subject = 'PHPMailer Test';
    $mail->Body = "This is a test email from PHPMailer setup.";

    if ($mail->send()) {
        echo 'Test email sent successfully!';
    } else {
        echo 'Mailer Error: ' . $mail->ErrorInfo;
    }
} catch (Exception $e) {
    echo 'Exception: ' . $e->getMessage();
}
