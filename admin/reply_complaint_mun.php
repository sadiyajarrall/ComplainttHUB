<?php
ob_start(); // Start output buffering
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Redirect to login if user is not logged in
if (!isset($_SESSION['department_admin_id'])) {
    header("Location: subadmin_login.php");
    exit();
}

// Ensure complaint_id is provided in the URL
if (!isset($_GET['complaint_id'])) {
    die("Complaint ID not provided.");
}

include 'db.php';


$complaint_id = (int) $_GET['complaint_id'];
$mediator_id = $_SESSION['department_admin_id'];

// Handle new message submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<pre>";
    print_r($_POST); // Show submitted data
    echo "</pre>";

    if (empty($_POST['message'])) {
        die("❌ Message is empty.");
    }

    $message = mysqli_real_escape_string($conn, $_POST['message']);

    echo "Inserting message: $message<br>";

    $insert = "INSERT INTO complaint_reports 
               (complaint_id, sender_role, sender_id, message, sent_at) 
               VALUES ('$complaint_id', 'mediator', '$user_id', '$message', NOW())";

    echo "Query: $insert<br>";

    if (mysqli_query($conn, $insert)) {
        echo "✅ Message inserted successfully. Redirecting...";
        header("Location: reply_complaint_mun.php?complaint_id=$complaint_id");
        exit();
    } else {
        die("❌ Message insert failed: " . mysqli_error($conn));
    }
}

// Mark mediator messages as read
$update = "UPDATE complaint_reports 
           SET is_read = 1 
           WHERE complaint_id = $complaint_id 
             AND sender_role = 'user' 
             AND is_read = 0";
mysqli_query($conn, $update);

// Fetch chat messages
$query = "SELECT * FROM complaint_reports WHERE complaint_id = '$complaint_id' ORDER BY sent_at ASC";
$messages = mysqli_query($conn, $query);

if (!$messages) {
    die("❌ Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Complaint Report</title>
    <link rel="stylesheet" href="../css/styles.css">
    <style>
   .chat-box {
    max-width: 700px;
    margin: 30px auto;
    background: #f4f7fc;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.chat-message {
    max-width: 70%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 8px;
    background: #fff;
    clear: both;
}

.chat-message.mediator {
       width: 90%;
    background-color: 		#d9ecf2;
    border-right: 5px solid #002147;
    float: right;
    text-align: right;
}

.chat-message.user {
        width: 100%;
    background-color: 	#ffffe0;
    border-left: 5px solid #ffcc00;
    float: left;
    text-align: left;
}

.chat-form textarea {
    width: 100%;
    height: 80px;
    border-radius: 6px;
    padding: 10px;
    font-family: Poppins;
}

.chat-form button {
    background-color: #002147;
    color: white;
    padding: 13px 25px;
    border: none;
    border-radius: 6px;
    margin-top: 10px;
    font-size: 20px;
}

    </style>
</head>
<body>
    <header>
    <h1>Complaint HUB | Municipal Admin Panel</h1>
    <nav>
        <ul>
            <li><a href="municipal_dashboard.php">⬅Back to Dashboard</a></li>
            <li><a href="subadmin_login.php">Logout</a></li>
        </ul>
    </nav>
</header>

<div class="chat-box">
    <h2>Report Discussion for Complaint #<?= $complaint_id ?></h2>
    <?php while ($msg = mysqli_fetch_assoc($messages)): ?>
        <div class="chat-message <?= $msg['sender_role'] ?>">
            <strong><?= ucfirst($msg['sender_role']) ?>:</strong> <?= htmlspecialchars($msg['message']) ?><br>
            <small><i><?= $msg['sent_at'] ?></i></small>
        </div>
    <?php endwhile; ?>

    <form method="post" class="chat-form">
        <textarea name="message" required placeholder="Write your message..."></textarea>
        <button type="submit">Send</button>
    </form>
</div>

<footer style="text-align: center; background: #002147; color: white; padding: 15px; margin-top: 50px;">
    &copy; 2025 Complaint HUB. All rights reserved.
</footer>
</body>
</html>

<?php ob_end_flush(); ?>