<?php
require_once '../config/database.php';

// Unset Admin Session Variables
unset($_SESSION['admin_logged_in']);
unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);
unset($_SESSION['admin_role']);

// Redirect to Admin Login
header("Location: login.php");
exit();
?>
