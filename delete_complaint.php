<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username']) || !isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['id'])) {
    $complaint_id = intval($_GET['id']);

    // Only delete if it belongs to this user and is still pending
    $query = "DELETE FROM complaints WHERE id = ? AND user_id = ? AND status = 'pending'";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $complaint_id, $user_id);

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        $_SESSION['status_message'] = "Complaint deleted successfully.";
    } else {
        $_SESSION['status_message'] = "Failed to delete complaint. It may have already been processed.";
    }

    $stmt->close();
} else {
    $_SESSION['status_message'] = "Invalid complaint ID.";
}

header("Location: track_status.php");
exit();
?>
