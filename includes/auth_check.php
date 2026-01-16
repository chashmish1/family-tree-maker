<?php
/**
 * Authentication Check
 * Validates user session and redirects to login if not authenticated
 */

session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['username'])) {
    // Get the base path dynamically
    $base = str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME'])));
    header("Location: " . $base . "/auth/login.php");
    exit();
}

// Optional: Regenerate session ID periodically for security
if (!isset($_SESSION['last_regeneration'])) {
    $_SESSION['last_regeneration'] = time();
} elseif (time() - $_SESSION['last_regeneration'] > 300) {
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
}
?>
