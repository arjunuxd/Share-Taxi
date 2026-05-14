<?php
/**
 * logout.php - Logout Handler
 * Share Taxi Application
 */
session_start();

// Destroy all session data
session_unset();
session_destroy();

// Redirect to login page
header("Location: login.php");
exit();
?>
