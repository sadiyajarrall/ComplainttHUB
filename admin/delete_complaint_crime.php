<?php

session_start();
if (!isset($_SESSION['department_admin_id']) || $_SESSION['department_name'] !== 'police') {
    header("Location: subadmin_login.php");
    exit();
}

include("db.php");

if (isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);

    $query = "DELETE FROM complaints WHERE id = $delete_id AND department = 'Police'";

    if (mysqli_query($conn, $query)) {
        header("Location: police_dashboard.php?status=deleted");
        exit();
    } else {
        die("Error deleting complaint: " . mysqli_error($conn));
    }
} else {
    header("Location: police_dashboard.php");
    exit();
}
?>