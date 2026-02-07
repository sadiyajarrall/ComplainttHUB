<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs
    $message = trim($_POST['message']);
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';

    // Validate required fields
    if (empty($name) || empty($message)) {
        die("Name and feedback message are required.");
    }

    // If user is logged in, override name and email from DB to prevent tampering
    if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT full_name, email FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($db_name, $db_email);
    if ($stmt->fetch()) {
        $name = $db_name;
        $email = $db_email;
    }
    $stmt->close();

    // Insert with user_id
    $stmt = $conn->prepare("INSERT INTO feedback (message, submitted_at, user_id) VALUES ( ?, NOW(), ?)");
    $stmt->bind_param("si", $message, $user_id);
} 

if ($stmt->execute()) {
    echo '
    <div style="
        max-width: 700px;
        margin: 50px auto;
        padding: 30px;
        border-radius: 10px;
        background-color: #e9f7ef;
        box-shadow: 0 4px 12px rgba(0, 128, 0, 0.1);
        font-family: Arial, sans-serif;
        text-align: center;
        color: #155724;
    ">
        <h2>Thank you, ' . htmlspecialchars($name) . ', for your feedback!</h2>
        <p>We appreciate your input and will use it to improve our services.</p>
        <a href="index.php" style="
            display: inline-block;
            margin-top: 20px;
            padding: 12px 25px;
            font-size: 16px;
            color: white;
            background-color: #007bff;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        " onmouseover="this.style.backgroundColor=\'#0056b3\'" onmouseout="this.style.backgroundColor=\'#007bff\'">
            Back to Home
        </a>
    </div>
    ';
} else {
    echo '
    <div style="
        max-width: 700px;
        margin: 50px auto;
        padding: 30px;
        border-radius: 10px;
        background-color: #fff3f3;
        box-shadow: 0 4px 12px rgba(255, 0, 0, 0.1);
        font-family: Arial, sans-serif;
        text-align: center;
        color: #dc3545;
    ">
        <h2>Error</h2>
        <p>We encountered a problem while processing your request:</p>
        <p style="margin-top: 10px; font-weight: bold;">' . htmlspecialchars($stmt->error) . '</p>
        <a href="index.php" style="
            display: inline-block;
            margin-top: 20px;
            padding: 12px 25px;
            font-size: 16px;
            color: white;
            background-color: #6c757d;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        " onmouseover="this.style.backgroundColor=\'#5a6268\'" onmouseout="this.style.backgroundColor=\'#6c757d\'">
            Back to Home
        </a>
    </div>
    ';
}



    $stmt->close();
    $conn->close();
} else {
    echo "Invalid request method.";
}
?>
