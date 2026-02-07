<?php
  session_start();
  session_unset(); // Remove all session variables
  session_destroy(); // Destroy the session
  header("Location: index.php"); // Redirect to homepage
  exit();




if (isset($_GET['timeout']) && $_GET['timeout'] == 1) {
    // Timed out due to inactivity
    header("Location: login.php?message=Session expired due to inactivity.");
} else {
    header("Location: login.php?message=You have been logged out.");
}
exit();
?>