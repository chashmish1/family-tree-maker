<?php
/**
 * Edit/Rename Family Tree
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
    $tree_id = intval($_POST['tree_id']);
    $tree_name = sanitize_input($_POST['tree_name']);
    
    if (empty($tree_name)) {
        $_SESSION['error'] = 'Tree name is required.';
        header("Location: ../dashboard.php");
        exit();
    }
    
    // Verify ownership
    if (!user_owns_tree($conn, $user_id, $tree_id)) {
        $_SESSION['error'] = 'Unauthorized action.';
        header("Location: ../dashboard.php");
        exit();
    }
    
    // Update tree name
    $stmt = mysqli_prepare($conn, "UPDATE trees SET tree_name = ? WHERE id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, "sii", $tree_name, $tree_id, $user_id);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = 'Tree renamed successfully!';
    } else {
        $_SESSION['error'] = 'Failed to rename tree.';
    }
    
    mysqli_stmt_close($stmt);
}

header("Location: ../dashboard.php");
exit();
?>
