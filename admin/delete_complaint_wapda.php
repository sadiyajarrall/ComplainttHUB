<?php
session_start();
if (!isset($_SESSION['department_admin_id']) || $_SESSION['department_name'] !== 'wapda') {
    header("Location: subadmin_login.php");
    exit();
}

include("db.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);

    $delete_query = "DELETE FROM complaints WHERE id = $delete_id AND department = 'Wapda'";

    if (mysqli_query($conn, $delete_query)) {
        header("Location: wapda_dashboard.php?status=deleted");
        exit();
    } else {
        die("Error deleting complaint: " . mysqli_error($conn));
    }
} else {
    header("Location: wapda_dashboard.php");
    exit();
}
?>
