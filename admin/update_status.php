<?php 
session_start(); 
include("db.php");

// Ensure subadmin is logged in
if (!isset($_SESSION['department_admin_id']) || !isset($_SESSION['department_name'])) {
    header('Location: subadmin_login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $complaint_id = intval($_POST['complaint_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['new_status']);

    $update = "UPDATE complaints SET status = '$new_status' WHERE id = $complaint_id";
    if (mysqli_query($conn, $update)) {
        // Get department name from session
        $dept = strtolower($_SESSION['department_name']); // 'municipal', 'wapda', 'sanitation'

        // Build redirect path
        $redirect_page = "{$dept}_dashboard.php";

        // Optionally add success status in URL
        header("Location: $redirect_page?status=updated");
        exit();
    } else {
        $_SESSION['status_message'] = "Failed to update status.";
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    }
}
?>
