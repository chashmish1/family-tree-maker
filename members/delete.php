<?php
/**
 * Delete Family Member
 */
require_once '../includes/auth_check.php';
require_once '../includes/db.php';
require_once '../includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $_SESSION['error'] = 'Invalid request.';
        header("Location: /dashboard.php");
        exit();
    }
    
    $user_id = $_SESSION['user_id'];
    $member_id = intval($_POST['member_id']);
    $tree_id = intval($_POST['tree_id']);
    
    // Verify ownership
    if (!user_owns_tree($conn, $user_id, $tree_id)) {
        $_SESSION['error'] = 'Unauthorized action.';
        header("Location: /dashboard.php");
        exit();
    }
    
    // Verify member belongs to tree
    if (!member_in_tree($conn, $member_id, $tree_id)) {
        $_SESSION['error'] = 'Invalid member.';
        header("Location: /members/add.php?tree_id=" . $tree_id);
        exit();
    }
    
    // Delete member (cascade will delete relationships)
    $stmt = mysqli_prepare($conn, "DELETE FROM members WHERE id = ? AND tree_id = ?");
    mysqli_stmt_bind_param($stmt, "ii", $member_id, $tree_id);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = 'Member deleted successfully!';
    } else {
        $_SESSION['error'] = 'Failed to delete member.';
    }
    
    mysqli_stmt_close($stmt);
}

header("Location: /members/add.php?tree_id=" . $tree_id);
exit();
?>
