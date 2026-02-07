<?php
session_start();
session_unset();
session_destroy();
header("Location: subadmin_login.php");
exit();
?>
