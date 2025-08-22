<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

// Data from form
$name    = $_POST['name'];
$email   = $_POST['email'];
$subject = $_POST['subject'];
$message = $_POST['message'];

$mail = new PHPMailer(true);

try {
    // SMTP settings
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'rajmukherjee207@gmail.com'; // your Gmail
    $mail->Password   = 'your_app_password'; // Use Gmail App Password (not your Gmail login)
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    // Sender and recipient
    $mail->setFrom($email, $name);
    $mail->addAddress('rajmukherjee207@gmail.com'); // You receive the mail here

    // Email content
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body    = "<h3>From: $name<br>Email: $email<br>Message:</h3><p>$message</p>";

    $mail->send();
    echo "Message Sent Successfully!";
} catch (Exception $e) {
    echo "Failed: " . $mail->ErrorInfo;
}
