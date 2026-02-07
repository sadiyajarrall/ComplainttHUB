<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

session_start();

// Collect data from previous POST (ensure signup form posts here or set session beforehand)
$username = $_POST['username'] ?? '';
$email = $_POST['email'] ?? '';

if (empty($username) || empty($email)) {
    die("Missing required data.");
}

$code = rand(100000, 999999);

$_SESSION['username'] = $username;
$_SESSION['email'] = $email;
$_SESSION['code'] = $code;

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'sadianaveed1023@gmail.com'; // Your Gmail address
    $mail->Password = 'tmwy feai rrfu ogmt';      // App password
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('sadiyajarral@gmail.com', 'Complaint HUB Signup');
    $mail->addAddress($email, $username);

    $mail->isHTML(true);
    $mail->Subject = 'Your Complaint HUB Verification Code';
    $mail->Body    = "Hi <strong>$username</strong>,<br>Your verification code is <b>$code</b><br>Please enter it on the next screen to complete your signup.";

    $mail->send();

    // Redirect to verification form
    header("Location: verify.php");
    exit();
} catch (Exception $e) {
    echo "Verification failed. Mailer Error: {$mail->ErrorInfo}";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Email Verification - Complaint HUB</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

    <!-- Header -->
    <header>
        <h1>Complaint HUB</h1>
        <nav>
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="login.html">Login</a></li>
                <li><a href="signup.html">Sign Up</a></li>
            </ul>
        </nav>
    </header>

    <!-- Verification Form -->
    <section class="form-container">
        <div class="form-section">
            <h2>Email Verification</h2>
            <p>A 6-digit verification code has been sent to your email. Please enter it below:</p>
            <form action="php/verify_code.php" method="POST">
                <label for="code">Verification Code</label>
                <input type="text" name="code" id="code" pattern="\d{6}" maxlength="6" placeholder="Enter 6-digit code" required>

                <button type="submit">Verify Email</button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025 Complaint HUB. All rights reserved.</p>
        <p>Contact: support@complainthub.com | +92 123 4567890</p>
    </footer>

</body>

<!-- Style Consistent with Sign Up Page -->
<style>
/* Reuse your Sign Up styling logic */
body {
    margin: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f3f4f6;
}

header {
    background: #002147;
    padding: 20px;
    color: white;
    text-align: center;
}

header h1 {
    margin: 0;
}

nav ul {
    list-style: none;
    padding: 0;
    margin-top: 10px;
    display: flex;
    justify-content: center;
    gap: 20px;
}

nav ul li a {
    color: white;
    text-decoration: none;
    font-weight: 500;
    padding: 6px 12px;
    transition: background 0.3s;
}

nav ul li a:hover,
nav ul li a.active {
    background: #ffcc00;
    color: #002147;
    border-radius: 4px;
}

.form-container {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 75vh;
}

.form-section {
    background: white;
    padding: 30px;
    width: 90%;
    max-width: 400px;
    border-radius: 10px;
    box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.15);
    text-align: center;
}

label {
    display: block;
    margin: 10px 0 5px;
    font-weight: 600;
    color: #002147;
}

input {
    width: 100%;
    padding: 12px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 1rem;
    transition: border 0.3s ease-in-out;
}

input:focus {
    border-color: #ffcc00;
    outline: none;
}

button {
    width: 100%;
    padding: 12px;
    background: #002147;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 1rem;
    cursor: pointer;
    transition: background 0.3s ease-in-out;
}

button:hover {
    background: #ffcc00;
    color: #002147;
}

footer {
    text-align: center;
    padding: 20px;
    background: #002147;
    color: white;
}
</style>
</html>
