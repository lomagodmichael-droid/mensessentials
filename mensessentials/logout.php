<?php
session_start(); // Start the session

// 1. Unset ALL session variables
$_SESSION = [];

// 2. Destroy the session cookie (if used)
if (ini_get("session.use_cookies")) {
    $cookieParams = session_get_cookie_params();
    setcookie(
        session_name(), // Session cookie name
        '', // Empty value to delete
        time() - 42000, // Expire in the past
        $cookieParams["path"],
        $cookieParams["domain"],
        $cookieParams["secure"], // Use HTTPS if your site supports it
        $cookieParams["httponly"] // Prevent JS access (security)
    );
}

// 3.彻底销毁 session
session_destroy();

// 4. Redirect to login page with a message
header("Location: login.php?message=You have been logged out successfully!");
exit; // Stop script execution
?>