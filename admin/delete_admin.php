<?php
session_start();
if (!isset($_SESSION['master_admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
?>
<?php
require 'db.php';

if (isset($_GET['id'])) {
    $admin_id = intval($_GET['id']);
    $sql = "DELETE FROM department_admins WHERE id = $admin_id";
    if (mysqli_query($conn, $sql)) {
        header("Location: view_admins.php?msg=Admin deleted successfully");
    } else {
        echo "Error deleting admin: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request.";
}
?>
