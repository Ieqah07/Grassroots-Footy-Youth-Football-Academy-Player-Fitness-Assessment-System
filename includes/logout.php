<?php

session_start();

// Remove all session variables
session_unset();

// Destroy the current session
session_destroy();

// Return to login page
header("Location: ../pages/login.html");
exit();

?>