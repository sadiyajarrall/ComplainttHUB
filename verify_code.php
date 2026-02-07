<?php
session_start();
require_once 'db.php';

$errors = [];
$success = "";

// Check if user has pending verification email in session
if (!isset($_SESSION['pending_email'])) {
    // No pending verification, redirect to signup
    header("Location: signup.php");
    exit();
}

$email = $_SESSION['pending_email'];  // Use pending_email until verified

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['verify'])) {
    $entered_code = trim($_POST['verification_code']);

    if (empty($entered_code)) {
        $errors[] = "Please enter the verification code.";
    } elseif (!is_numeric($entered_code)) {
        $errors[] = "Invalid code format.";
    }

    if (empty($errors)) {
        // Get stored verification code for this email if not yet verified
        $stmt = $conn->prepare("SELECT verification_code FROM users WHERE email = ? AND is_verified = 0");
        if ($stmt) {
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $stmt->bind_result($correct_code);

            if ($stmt->fetch()) {
                $stmt->close();

                // Compare entered code with stored code
                if ((int)$entered_code === (int)$correct_code) {
                    // Update user to verified and clear verification code
                    $verification_code_cleared = 0;
                    $update = $conn->prepare("UPDATE users SET is_verified = 1, verification_code = ? WHERE email = ?");
                    if ($update) {
                        $update->bind_param('is', $verification_code_cleared, $email);
                        if ($update->execute()) {
                            $update->close();

                            // Move session data from pending to verified user session
//                            $_SESSION['email'] = $_SESSION['pending_email'];
//                            $_SESSION['username'] = $_SESSION['pending_username'];

                            // Remove pending session vars
                            unset($_SESSION['pending_email']);
                            unset($_SESSION['pending_username']);

                            $success = "Your account has been successfully verified. You can now <a href='login.php'>login</a>.";
                        } else {
                            $errors[] = "Failed to update verification status.";
                        }
                    } else {
                        $errors[] = "Failed to prepare verification update.";
                    }
                } else {
                    $errors[] = "Incorrect verification code.";
                }
            } else {
                $errors[] = "Invalid request or account already verified.";
                $stmt->close();
            }
        } else {
            $errors[] = "Database error. Please try again later.";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify Code - Complaint HUB</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f4f4;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }
        .verify-container {
            background: #fff;
            padding: 30px 40px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            width: 400px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-top: 15px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
        }
        .btn {
            width: 100%;
            background-color: #007BFF;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        .message {
            margin: 10px 0;
            color: red;
            font-size: 14px;
        }
        .success {
            color: green;
            font-size: 16px;
        }
        a {
            color: #007BFF;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="verify-container">
        <h2>Email Verification</h2>

        <?php if (!empty($errors)) : ?>
            <div class="message">
                <?php foreach ($errors as $error) echo "<div>$error</div>"; ?>
            </div>
        <?php endif; ?>

        <?php if ($success) : ?>
            <div class="success"><?= $success ?></div>
        <?php else : ?>
            <form method="POST" action="">
                <input type="text" name="verification_code" placeholder="Enter your verification code" required>
                <button class="btn" type="submit" name="verify">Verify</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
