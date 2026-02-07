<?php
include('db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    if (empty($email)) {
        header('Location: ../forgot_password.php?error=empty');
        exit();
    }

    // Check if email exists
    $stmt = $conn->prepare('SELECT user_id FROM registration WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $user_id = $row['user_id'];
        // Generate token
        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
        // Save token to DB (create table if not exists)
        $conn->query('CREATE TABLE IF NOT EXISTS password_resets (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            email VARCHAR(255) NOT NULL,
            token VARCHAR(64) NOT NULL,
            expires_at DATETIME NOT NULL
        )');
        // Remove old tokens for this user
        $del = $conn->prepare('DELETE FROM password_resets WHERE user_id = ?');
        $del->bind_param('i', $user_id);
        $del->execute();
        // Insert new token
        $ins = $conn->prepare('INSERT INTO password_resets (user_id, email, token, expires_at) VALUES (?, ?, ?, ?)');
        $ins->bind_param('isss', $user_id, $email, $token, $expires);
        $ins->execute();
        // Send email using PHPMailer (Gmail SMTP)
        require_once __DIR__ . '/PHPMailer/PHPMailer.php';
        require_once __DIR__ . '/PHPMailer/SMTP.php';
        require_once __DIR__ . '/PHPMailer/Exception.php';
        require_once __DIR__ . '/email_config.php';

        $mail = new PHPMailer\PHPMailer\PHPMailer();
        try {
            $mail->SMTPDebug = 2; // Enable verbose debug output
            $mail->isSMTP();
            $mail->Host = $EMAIL_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = $EMAIL_USERNAME;
            $mail->Password = $EMAIL_PASSWORD;
            $mail->Port = 2525; // Use the same port as test_send.php
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;

            $mail->setFrom($EMAIL_FROM, $EMAIL_FROM_NAME);
            $mail->addAddress($email);
            $mail->isHTML(true);
            $reset_link = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF'], 2) . "/reset_password.php?token=$token";
            $mail->Subject = 'Password Reset Request';
            $mail->Body = "<p>Hi,</p><p>Click the link below to reset your password:</p><p><a href='$reset_link' style='color:#1d2b64;font-weight:bold;'>Reset Password</a></p><p>If you did not request this, just ignore this email.</p>";

            if ($mail->send()) {
                header('Location: ../forgot_password.php?sent=1');
                exit();
            } else {
                header('Location: ../forgot_password.php?error=mailfail');
                exit();
            }
        } catch (Exception $e) {
            header('Location: ../forgot_password.php?error=mailfail');
            exit();
        }
    } else {
        header('Location: ../forgot_password.php?error=notfound');
        exit();
    }
} else {
    header('Location: ../forgot_password.php');
    exit();
}
