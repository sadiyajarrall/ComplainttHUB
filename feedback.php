<?php
session_start();
require_once 'db.php';

// Check login with username session (same as other pages)
if (!isset($_SESSION['username']) || !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Fetch user info using user_id (more reliable than username/email)
$stmt = $conn->prepare("SELECT full_name, email FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("User data not found.");
}

$user = $result->fetch_assoc();
$full_name = $user['full_name'];
$user_email = $user['email'];

$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = trim($_POST['message']);
    if (empty($message)) {
        $error = "Please enter your feedback message.";
    } else {
    $insert_stmt = $conn->prepare("INSERT INTO feedback (message, user_id) VALUES (?, ?)");
$insert_stmt->bind_param("si", $message, $user_id);



        if ($insert_stmt->execute()) {
            $success = "Thank you for your feedback!";
        } else {
            $error = "Error submitting feedback: " . $conn->error;
        }
        $insert_stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Submit Feedback - Complaint HUB</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/styles.css">
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f0f2f5;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* Header */
    header {
      background-color: #002147;
      color: #fff;
      padding: 20px 0;
      text-align: center;
      font-size: 1.6rem;
      font-weight: bold;
      letter-spacing: 1px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    /* Form */
    .main-content {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 30px 15px;
    }

    .form-container {
      width: 100%;
      max-width: 500px;
      background-color: #ffffff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    }

    h2 {
      text-align: center;
      color: #002147;
      margin-bottom: 25px;
    }

    .status-message {
      text-align: center;
      font-weight: bold;
      margin-bottom: 15px;
    }

    .status-message.error {
      color: red;
    }

    .status-message.success {
      color: green;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: #002147;
    }

    input, textarea {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 1rem;
      margin-bottom: 20px;
      box-sizing: border-box;
    }

    input:focus, textarea:focus {
      border-color: #ffcc00;
      outline: none;
    }

    textarea {
      resize: vertical;
      min-height: 100px;
    }

    button {
      width: 100%;
      padding: 12px;
      background-color: #002147;
      color: #fff;
      font-size: 1rem;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    button:hover {
      background-color: #ffcc00;
      color: #002147;
    }

    /* Footer */
    footer {
      background-color: #002147;
      color: #fff;
      text-align: center;
      padding: 15px 10px;
      font-size: 0.95rem;
      margin-top: auto;
    }

    @media (max-width: 480px) {
      .form-container {
        padding: 20px;
      }

      h2 {
        font-size: 1.4rem;
      }
    }
  </style>
</head>
<body>

<header>
    <h1>Complaint HUB</h1>
    <nav>
        <ul>
            <li><a href="index.php">HomePage</a></li>
            <li><a href="track_status.php">Track Status</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
</header>

<div class="main-content">
  <div class="form-container">
    <h2>Submit Feedback</h2>

    <?php if (!empty($error)) : ?>
      <p class="status-message error"><?php echo htmlspecialchars($error); ?></p>
    <?php elseif (!empty($success)) : ?>
      <p class="status-message success"><?php echo htmlspecialchars($success); ?></p>
    <?php endif; ?>

    <form action="submit_feedback.php" method="post">
      <label for="name">Name *</label>
      <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($full_name); ?>" readonly>

      <label for="email">Email (optional)</label>
      <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user_email); ?>" readonly>

      <label for="message">Feedback *</label>
      <textarea id="message" name="message" required placeholder="Write your feedback here..."><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>

      <button type="submit">Send Feedback</button>
    </form>
  </div>
</div>

<footer>
  &copy; <?php echo date('Y'); ?> Complaint HUB. All rights reserved.
</footer>

</body>
</html>
