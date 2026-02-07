<?php
if (isset($_SESSION['status_message'])) {
    echo "<p>" . $_SESSION['status_message'] . "</p>";
    unset($_SESSION['status_message']);
}
?>

<?php if (isset($_SESSION['status_message'])): ?>
    <p style="color: green;"><?= $_SESSION['status_message']; unset($_SESSION['status_message']); ?></p>
<?php endif; ?>

<?php 
  session_start(); 

  if (!isset($_SESSION['username'])) {
  	$_SESSION['msg'] = "You must log in first";
  	header('location: login.php');
  }
  if (isset($_GET['logout'])) {
  	session_destroy();
  	unset($_SESSION['username']);
  	header("location: login.php");
  }
?>

<?php
//session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];  // Make sure this is set at login
$query = "SELECT * FROM complaints WHERE user_id='$user_id' ORDER BY date_submitted DESC";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

// Fetch unread message flags per complaint
$unread_map = [];
$unread_result = mysqli_query($conn, "SELECT complaint_id, COUNT(*) AS unread_count FROM complaint_reports WHERE sender_role = 'mediator' AND complaint_id IN (SELECT id FROM complaints WHERE user_id = '$user_id') AND is_read = 0 GROUP BY complaint_id");
if ($unread_result) {
    while ($row = mysqli_fetch_assoc($unread_result)) {
        $unread_map[$row['complaint_id']] = $row['unread_count'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Track Complaint Status - Complaint HUB</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>

<header>
    <h1>Complaint HUB</h1>
    <nav>
        <ul>
            <li><a href="index.php">HomePage</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
</header>

<section class="form-container">
    <div class="form-section">
        <h2>Your Submitted Complaints</h2>
        <?php if (mysqli_num_rows($result) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Complaint ID</th>
                        <th>Department</th>
                        <th>Issue Type</th>
                        <th>Description</th>
                        <th>Status</th>
                        
                        <th>Date Submitted</th>
                        <th>Action</th> 
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['department']; ?></td>
                            <td><?php echo $row['complaint_type']; ?></td>
                            <td><?php echo $row['description']; ?></td>
                           <td>
    <?php echo ucfirst($row['status']); ?>
    <?php if (strtolower($row['status']) == 'pending'): ?>
        <a href="delete_complaint.php?id=<?= $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this complaint?');" title="Delete Complaint">
            🗑️
        </a>
    <?php endif; ?>
</td>

                            
                            <td><?php echo $row['date_submitted']; ?></td>
                         <td> <a href="complaint_report.php?complaint_id=<?= $row['id']; ?>" class="report-btn">Report
                             <?php if (!empty($unread_map[$row['id']])): ?>
                                        <span class="red-dot"></span>
                                    <?php endif; ?>
                             </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No complaints found.</p>
        <?php endif; ?>
    </div>
</section>

<footer>
    <p>&copy; 2025 Complaint HUB. All rights reserved.</p>
</footer>

<style>
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
th, td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ccc;
}
th {
    background-color: #002147;
    color: white;
}
td {
    background-color: #f9f9f9;
}
    .report-btn {
    display: inline-block;
    padding: 6px 12px;
    background-color: #ffcc00;
    color: #002147;
    text-decoration: none;
    font-weight: 600;
    border-radius: 5px;
    font-size: 14px;
    transition: background-color 0.3s ease;
}

.report-btn {
    display: inline-block;
    padding: 15px 20px;
    background-color: #ffcc00;
    color: #002147;
    text-decoration: none;
    font-weight: 600;
    border-radius: 5px;
    font-size: 16px;
    position: relative;
    transition: background-color 0.3s ease;
}
.report-btn:hover {
    background-color: #f1c40f;
    color: #000;
}
.red-dot {
    position: absolute;
    top: -4px;
    right: -4px;
    height: 10px;
    width: 10px;
    background: red;
    border-radius: 50%;
}
</style>

</body>
</html>
