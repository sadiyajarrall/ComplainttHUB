<?php
session_start();

if (!isset($_SESSION['department_admin_id'])) {
    header("Location: subadmin_login.php");
    exit();
}

include '../db.php';

if (!isset($_GET['complaint_id'])) {
    die("Complaint ID not provided.");
}

$complaint_id = (int) $_GET['complaint_id'];
$mediator_id = $_SESSION['department_admin_id'];
$department = $_SESSION['department_name']; // Ensure this is set during login

// Fetch list of complaints for this department
$complaints_query = "SELECT * FROM complaints WHERE department = '$department'";
$complaints = mysqli_query($conn, $complaints_query);
if (!$complaints) {
    die("Failed to load complaints: " . mysqli_error($conn));
}

// Get the complaint details (optional)
$query = "SELECT * FROM complaints WHERE id = $complaint_id";
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
$complaint = mysqli_fetch_assoc($result);

// Handle mediator message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['message'])) {
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $insert = "INSERT INTO complaint_reports (complaint_id, sender_role, sender_id, message) 
               VALUES ('$complaint_id', 'mediator', '$mediator_id', '$message')";

    if (!mysqli_query($conn, $insert)) {
        die("Failed to send message: " . mysqli_error($conn));
    }
}

// Fetch chat messages
$messages_query = "SELECT * FROM complaint_reports 
                   WHERE complaint_id = '$complaint_id' 
                   ORDER BY sent_at ASC";
$messages_result = mysqli_query($conn, $messages_query);
if (!$messages_result) {
    die("Failed to load messages: " . mysqli_error($conn));
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mediator Complaint Reports</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: left;
        }
        th {
            background: #002147;
            color: white;
        }
        a.btn {
            padding: 6px 12px;
            background: #ffcc00;
            color: black;
            text-decoration: none;
            border-radius: 4px;
        }
        a.btn:hover {
            background: #ffdb4d;
        }
    </style>
</head>
<body>
<h2 style="text-align:center;">Complaint Reports for Your Department</h2>
<table>
    <thead>
        <tr><th>Complaint ID</th><th>User ID</th><th>Description</th><th>Action</th></tr>
    </thead>
    <tbody>
    <?php while ($row = mysqli_fetch_assoc($complaints)): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['user_id'] ?></td>
            <td><?= htmlspecialchars($row['description']) ?></td>
            <td>
                <a class="btn" href="reply_complaint.php?complaint_id=<?= $row['id'] ?>">Report</a>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>
</body>
</html>
