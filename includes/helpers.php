<?php
/**
 * Helper Functions
 * Common utility functions for sanitization and validation
 */

/**
 * Sanitize input to prevent XSS
 */
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Validate email format
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Hash password securely
 */
function hash_password($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Verify password against hash
 */
function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Generate CSRF token
 */
function generate_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 */
function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Format date for display
 */
function format_date($date) {
    if (empty($date)) return 'Unknown';
    return date('F j, Y', strtotime($date));
}

/**
 * Check if user owns a tree
 */
function user_owns_tree($conn, $user_id, $tree_id) {
    $stmt = mysqli_prepare($conn, "SELECT id FROM trees WHERE id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $tree_id, $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $owns = mysqli_num_rows($result) > 0;
    mysqli_stmt_close($stmt);
    return $owns;
}

/**
 * Check if member belongs to tree
 */
function member_in_tree($conn, $member_id, $tree_id) {
    $stmt = mysqli_prepare($conn, "SELECT id FROM members WHERE id = ? AND tree_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $member_id, $tree_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $exists = mysqli_num_rows($result) > 0;
    mysqli_stmt_close($stmt);
    return $exists;
}

/**
 * Prevent circular relationships
 */
function would_create_circular_relationship($conn, $member_id, $related_member_id, $relationship_type) {
    // Prevent self-relationship
    if ($member_id == $related_member_id) {
        return true;
    }
    
    // Additional logic can be added here to check for circular parent-child chains
    // For simplicity, we're just preventing direct self-relationships
    return false;
}
?>
