<?php
require 'db.php'; // include your DB connection

if (isset($_GET['email'])) {
    $email = trim($_GET['email']);
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    echo ($result->num_rows > 0) ? "Email already registered" : " ";
}
?>
