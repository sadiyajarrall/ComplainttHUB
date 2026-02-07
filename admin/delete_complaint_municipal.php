<?php
//session_name("municipal_session");
session_start();
if (!isset($_SESSION['department_admin_id']) || $_SESSION['department_name'] !== 'municipal') {
    header("Location: subadmin_login.php");
    exit();
}

include("db.php");

if (isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);

    // Delete the complaint from the database
    $query = "DELETE FROM complaints WHERE id = $delete_id AND department = 'Municipal'";
    if (mysqli_query($conn, $query)) {
        header("Location: municipal_dashboard.php?status=deleted");
    } else {
        die("Error deleting complaint: " . mysqli_error($conn));
    }
} else {
    header("Location: municipal_dashboard.php");
    exit();
}
?>
