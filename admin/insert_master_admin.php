<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "ch";

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set admin details
$full_name = "Bilal Yasar";
$email = "master@complainthub.com";
$password_plain = "iamadmin";
$hashed_password = password_hash($password_plain, PASSWORD_DEFAULT);

// Prepare SQL (no role column here, since your table is master_admin with 3 columns)
$sql = "INSERT INTO master_admin (full_name, email, password) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "sss", $full_name, $email, $hashed_password);

    if (mysqli_stmt_execute($stmt)) {
        echo "✅ Master admin inserted successfully!";
    } else {
        echo "❌ Error executing insert: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
} else {
    echo "❌ Query preparation failed: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
