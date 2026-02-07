<?php
// Load PHPMailer
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// 1) Instantiate PHPMailer
$mail = new PHPMailer(true);

try {
    // 2) Turn on SMTP debugging
    $mail->SMTPDebug  = 2;           // 0 = off, 1 = client, 2 = client+server
    $mail->Debugoutput = 'html';

    // 3) SMTP config
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'sadianaveed1023@gmail.com';       // your Gmail
    $mail->Password   = 'tmwy feai rrfu ogmt';    // your 16‑char App Password
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    // 4) Recipients & content
    $mail->setFrom('sadianaveed1023@gmail.com', 'Complaint HUB');
    $mail->addAddress('sadianaveed1023@gmail.com', 'Test Recipient');
    $mail->isHTML(true);
    $mail->Subject = 'PHPMailer Test';
    $mail->Body    = '<p>If you get this, email is working!</p>';

    // 5) Send
    $mail->send();
    echo "Test email sent successfully!";
} catch (Exception $e) {
    echo "Mailer Error: " . $mail->ErrorInfo;
}
?>