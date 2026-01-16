<?php
/**
 * Configuration - Base URL Helper
 * Add this to the top of every PHP file that needs URL generation
 */

// Detect if we're in a subdirectory
$script_name = $_SERVER['SCRIPT_NAME'];
$base_path = str_replace('\\', '/', dirname($script_name));

// Remove trailing slash
$base_path = rtrim($base_path, '/');

// Define base URL constant
if (!defined('BASE_URL')) {
    define('BASE_URL', $base_path);
}

/**
 * Generate URL relative to application root
 * Usage: url('/dashboard.php') or url('/auth/login.php')
 */
function url($path) {
    return BASE_URL . $path;
}
?>
