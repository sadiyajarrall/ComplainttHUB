<?php
session_start();

if (!isset($_SESSION['master_admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

include("../db.php");

if (!isset($_GET['complaint_id'])) {
    die("Complaint ID not provided.");
}

$complaint_id = (int) $_GET['complaint_id'];

// Fetch complaint info (optional)
$complaint_query = "SELECT c.*, u.full_name FROM complaints c JOIN users u ON c.user_id = u.id WHERE c.id = '$complaint_id'";
$complaint_result = mysqli_query($conn, $complaint_query);
if (!$complaint_result || mysqli_num_rows($complaint_result) === 0) {
    die("Invalid Complaint ID.");
}
$complaint = mysqli_fetch_assoc($complaint_result);

// Fetch chat messages
$message_query = "SELECT * FROM complaint_reports WHERE complaint_id = '$complaint_id' ORDER BY sent_at ASC";
$message_result = mysqli_query($conn, $message_query);
if (!$message_result) {
    die("Failed to load messages: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Report Chat</title>
    <link rel="stylesheet" href="../css/styles.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7fc;
            margin: 0;
        }
                header {
            background-color: #002147;
            color: white;
            padding: 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            margin: 0;
            font-size: 2.5rem;
            
        }

        header .btn {
            background-color: red;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 6px;
            transition: 0.3s ease-in-out;
        }

        header .btn:hover {
            background-color: #ffcc00;
            color: white;
        }
      .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #004080;
            color: white;
            padding: 10px 20px;
            position: relative;
        }

        .chat-box {
            max-width: 800px;
            margin: 30px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .chat-message {
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 8px;
            background: #f4f7fc;
        }
        .chat-message.user {
            border-left: 5px solid #007bff;
        }
        .chat-message.mediator {
            border-left: 5px solid #ffc107;
        }
        .chat-message strong {
            display: block;
            margin-bottom: 5px;
        }
            footer {
      background-color: #1c2331;
      color: #ccc;
      text-align: center;
      padding: 20px;
      font-size: 0.9rem;
      margin-top: 250px;
    }
    </style>
</head>
<body>

<header>
    <h1>Report Chat - <?= htmlspecialchars($complaint['full_name']) ?></h1>
     <nav>
        <ul>
            
            <li><a href="master_dashboard.php" class="active">Back to Complaints</a></li>
<li><a href="admin_login.php">Logout</a></li>
           
        </ul>
    </nav>
    </header>

<div class="chat-box">
    <h2>Complaint By: <?= htmlspecialchars($complaint['full_name']) ?> (Department: <?= ucfirst($complaint['department']) ?>)</h2>

    <?php while ($msg = mysqli_fetch_assoc($message_result)): ?>
        <div class="chat-message <?= $msg['sender_role'] ?>">
            <strong><?= ucfirst($msg['sender_role']) ?>:</strong>
            <?= htmlspecialchars($msg['message']) ?><br>
            <small><i><?= $msg['sent_at'] ?></i></small>
        </div>
    <?php endwhile; ?>
</div>
 <!-- Footer -->
  <footer>
    <p>&copy; 2025 Complaint HUB. All rights reserved.</p>
    <p>Contact: support@complainthub.com | +92 123 4567890</p>
  </footer>
</body>
</html>
