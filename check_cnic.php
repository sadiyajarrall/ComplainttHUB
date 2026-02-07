<?php
require 'db.php'; // Include your DB connection

if (isset($_GET['cnic'])) {
    $cnic = trim($_GET['cnic']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE cnic = ?");
    $stmt->bind_param("s", $cnic);
    $stmt->execute();
    $result = $stmt->get_result();

    echo ($result->num_rows > 0) ? "CNIC already registered" : "";
}
?>
