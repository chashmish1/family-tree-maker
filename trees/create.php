<?php
/**
 * Create New Family Tree
 */
require_once '../includes/auth_check.php';
require_once '../includes/db.php';
require_once '../includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Verify CSRF token
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $_SESSION['error'] = 'Invalid request.';
        header("Location: ../dashboard.php");
        exit();
    }
    
    $user_id = $_SESSION['user_id'];
    $tree_name = sanitize_input($_POST['tree_name']);
    
    if (empty($tree_name)) {
        $_SESSION['error'] = 'Tree name is required.';
        header("Location: ../dashboard.php");
        exit();
    }
    
    // Insert new tree
    $stmt = mysqli_prepare($conn, "INSERT INTO trees (user_id, tree_name) VALUES (?, ?)");
    mysqli_stmt_bind_param($stmt, "is", $user_id, $tree_name);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = 'Family tree created successfully!';
    } else {
        $_SESSION['error'] = 'Failed to create tree.';
    }
    
    mysqli_stmt_close($stmt);
}

header("Location: ../dashboard.php");
exit();
?>
