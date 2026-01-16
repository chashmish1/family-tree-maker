<?php
/**
 * Delete Family Tree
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
    
    // Verify ownership
    if (!user_owns_tree($conn, $user_id, $tree_id)) {
        $_SESSION['error'] = 'Unauthorized action.';
        header("Location: ../dashboard.php");
        exit();
    }
    
    // Delete tree (cascade will delete members and relationships)
    $stmt = mysqli_prepare($conn, "DELETE FROM trees WHERE id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $tree_id, $user_id);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = 'Tree deleted successfully!';
    } else {
        $_SESSION['error'] = 'Failed to delete tree.';
    }
    
    mysqli_stmt_close($stmt);
}

header("Location: ../dashboard.php");
exit();
?>
