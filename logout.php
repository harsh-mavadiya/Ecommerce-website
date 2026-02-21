<?php
session_start();

// Unset user session variables
unset($_SESSION['user_id']);
unset($_SESSION['username']);
unset($_SESSION['user_role']);
unset($_SESSION['success']);
unset($_SESSION['error']);


// Keep admin session if exists, otherwise destroy session
if (!isset($_SESSION['admin_id'])) {
    session_destroy();
}

header("Location: index.php");
exit();
?>