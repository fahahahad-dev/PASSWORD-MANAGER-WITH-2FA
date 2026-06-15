<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';

function generateOTP($length = 6) {
    return rand(pow(10, $length-1), pow(10, $length)-1);
}

function sendOTP($email, $otp) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'farooqt1986@gmail.com'; // Your Gmail Email
        $mail->Password   = 'lllczdolmncfupty';      // Your Gmail Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587; // TCP

        // Recipients
        $mail->setFrom('farooqt1986@gmail.com', 'Muhammad Tayyab');
        $mail->addAddress($email);

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Password Manager App Verification Code';
        
        $mail->Body    = "Your OTP is: <b>$otp</b>";

        $mail->send();
        return true;
    } catch (Exception $e) {
        return "Error sending email: {$mail->ErrorInfo}";
    }
}
?>