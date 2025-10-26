<?php
session_start();

// Store user role before destroying session
$role = $_SESSION['role'] ?? null;

// Destroy all session data
session_unset();
session_destroy();

// Set success message
session_start();
$_SESSION['success'] = 'You have been successfully logged out.';

// Redirect to login page
header('Location: login.php');
exit();
?>