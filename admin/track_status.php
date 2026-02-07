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
            <li><a href="index.php">Home</a></li>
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
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['department']; ?></td>
                            <td><?php echo $row['complaint_type']; ?></td>
                            <td><?php echo $row['description']; ?></td>
                            <td><?php echo ucfirst($row['status']); ?></td>
                            <td><?php echo $row['date_submitted']; ?></td>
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
</style>

</body>
</html>
