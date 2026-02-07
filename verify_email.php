<?php
session_start();
include('db.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Load PHPMailer classes
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if (!isset($_SESSION['verify_email'])) {
    header('Location: login.php');
    exit();
}

$email = $_SESSION['verify_email'];
$errors = [];
$success = "";

// Function to send verification email
function sendVerificationEmail($toEmail, $code) {
    $mail = new PHPMailer(true);

    try {
        // Enable verbose debug output
//        $mail->SMTPDebug = 2;  // 0 = off, 1 = client messages, 2 = client and server messages
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'complainthubb@gmail.com';
        $mail->Password   = 'beeo unxu mqwz eyjv'; // Your app password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('complainthubb@gmail.com', 'Complaint HUB');
        $mail->addAddress($toEmail);

        $mail->isHTML(true);
        $mail->Subject = 'Email Verification Code for Complaint HUB';
        $mail->Body    = "Your verification code is: <b>$code</b><br>Please enter this code to verify your email address.";

        $mail->send();
        return true;
    } catch (Exception $e) {
        echo "Mailer Error: {$mail->ErrorInfo}";
        error_log("Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}

// Generate and send code if not sent yet
if (!isset($_SESSION['verification_code'])) {
    $code = rand(100000, 999999);
    $_SESSION['verification_code'] = $code;

    if (!sendVerificationEmail($email, $code)) {
        $errors[] = "Failed to send verification email. Please try again later.";
    }
}

if (isset($_POST['submit_code'])) {
    $user_code = trim($_POST['code']);
    if ($user_code == $_SESSION['verification_code']) {
        // Update DB: set is_verified=1 for this email
        $stmt = $conn->prepare("UPDATE users SET is_verified = 1, verification_code = 0 WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        // Clear session verification code and email
        unset($_SESSION['verification_code']);
        unset($_SESSION['verify_email']);

        $success = "Email verified successfully! You can now <a href='login.php'>login</a>.";
    } else {
        $errors[] = "Incorrect verification code.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify Email - Complaint HUB</title>
</head>
<body>
    <h2>Verify Your Email</h2>
    <p>A verification code has been sent to your email: <strong><?php echo htmlspecialchars($email); ?></strong></p>

    <?php if (!empty($errors)): ?>
        <div style="color: red;">
            <?php foreach ($errors as $e) { echo "<p>$e</p>"; } ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div style="color: green;"><?php echo $success; ?></div>
    <?php else: ?>
        <form method="POST">
            <label>Enter verification code:</label><br>
            <input type="text" name="code" required><br><br>
            <button type="submit" name="submit_code">Verify</button>
        </form>
    <?php endif; ?>
</body>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f6fa;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 450px;
            margin: 80px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        h2 {
            color: #002147;
            margin-bottom: 20px;
        }

        p {
            color: #333;
            font-size: 1rem;
        }

        strong {
            color: #002147;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px;
            font-size: 1rem;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-top: 10px;
            margin-bottom: 20px;
        }

        button {
            background-color: #002147;
            color: white;
            padding: 12px;
            width: 100%;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            cursor: pointer;
        }

        button:hover {
            background-color: #ffcc00;
            color: #002147;
        }

        .message {
            margin-top: 15px;
            font-weight: bold;
        }

        .error {
            color: red;
        }

        .success {
            color: green;
        }
    </style>
</html>
