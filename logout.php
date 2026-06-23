<?php
session_start();
session_unset();    // Remove all session variables
session_destroy();  // Destroy the session entirely
header("Location: login.php"); // Send them back to the login page
exit();
?>