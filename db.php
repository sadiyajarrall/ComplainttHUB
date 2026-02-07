<?php
$servername = "localhost";
$db_user = "root";
$db_pass = "";
$dbname = "ch";

$conn = new mysqli($servername, $db_user, $db_pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
