<?php
/**
 * Add Family Member
 */
require_once '../includes/auth_check.php';
require_once '../includes/db.php';
require_once '../includes/helpers.php';

$user_id = $_SESSION['user_id'];
$tree_id = isset($_GET['tree_id']) ? intval($_GET['tree_id']) : 0;

// Verify tree ownership
if (!user_owns_tree($conn, $user_id, $tree_id)) {
    $_SESSION['error'] = 'Unauthorized access.';
    header("Location: /dashboard.php");
    exit();
}

// Get tree info
$stmt = mysqli_prepare($conn, "SELECT tree_name FROM trees WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $tree_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$tree = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Get all members in this tree for relationship selection
$stmt = mysqli_prepare($conn, "SELECT id, full_name, gender FROM members WHERE tree_id = ? ORDER BY full_name");
mysqli_stmt_bind_param($stmt, "i", $tree_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$members = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);

// Handle form submission
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_member'])) {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $error = 'Invalid request.';
    } else {
        $full_name = sanitize_input($_POST['full_name']);
        $gender = sanitize_input($_POST['gender']);
        $birth_date = !empty($_POST['birth_date']) ? $_POST['birth_date'] : null;
        $death_date = !empty($_POST['death_date']) ? $_POST['death_date'] : null;
        $notes = sanitize_input($_POST['notes']);
        
        if (empty($full_name)) {
            $error = 'Full name is required.';
        } else {
            // Insert member
            $stmt = mysqli_prepare($conn, "INSERT INTO members (tree_id, full_name, gender, birth_date, death_date, notes) VALUES (?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "isssss", $tree_id, $full_name, $gender, $birth_date, $death_date, $notes);
            
            if (mysqli_stmt_execute($stmt)) {
                $success = 'Member added successfully!';
                $new_member_id = mysqli_insert_id($conn);
                
                // Handle relationships if specified
                if (!empty($_POST['parent_id'])) {
                    $parent_id = intval($_POST['parent_id']);
                    $rel_stmt = mysqli_prepare($conn, "INSERT INTO relationships (tree_id, member_id, related_member_id, relationship_type) VALUES (?, ?, ?, 'child')");
                    mysqli_stmt_bind_param($rel_stmt, "iii", $tree_id, $new_member_id, $parent_id);
                    mysqli_stmt_execute($rel_stmt);
                    mysqli_stmt_close($rel_stmt);
                    
                    // Add reverse relationship
                    $rel_stmt = mysqli_prepare($conn, "INSERT INTO relationships (tree_id, member_id, related_member_id, relationship_type) VALUES (?, ?, ?, 'parent')");
                    mysqli_stmt_bind_param($rel_stmt, "iii", $tree_id, $parent_id, $new_member_id);
                    mysqli_stmt_execute($rel_stmt);
                    mysqli_stmt_close($rel_stmt);
                }
                
                if (!empty($_POST['spouse_id'])) {
                    $spouse_id = intval($_POST['spouse_id']);
                    $rel_stmt = mysqli_prepare($conn, "INSERT INTO relationships (tree_id, member_id, related_member_id, relationship_type) VALUES (?, ?, ?, 'spouse')");
                    mysqli_stmt_bind_param($rel_stmt, "iii", $tree_id, $new_member_id, $spouse_id);
                    mysqli_stmt_execute($rel_stmt);
                    mysqli_stmt_close($rel_stmt);
                    
                    // Add reverse relationship
                    $rel_stmt = mysqli_prepare($conn, "INSERT INTO relationships (tree_id, member_id, related_member_id, relationship_type) VALUES (?, ?, ?, 'spouse')");
                    mysqli_stmt_bind_param($rel_stmt, "iii", $tree_id, $spouse_id, $new_member_id);
                    mysqli_stmt_execute($rel_stmt);
                    mysqli_stmt_close($rel_stmt);
                }
            } else {
                $error = 'Failed to add member.';
            }
            mysqli_stmt_close($stmt);
        }
    }
}

$csrf_token = generate_csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($tree['tree_name']); ?> - Family Tree Builder</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="/dashboard.php" class="navbar-brand">Family Tree Builder</a>
            <div class="navbar-menu">
                <a href="/dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                <a href="/auth/logout.php" class="btn btn-secondary">Logout</a>
            </div>
        </div>
    </nav>
    
    <main class="container">
        <h1><?php echo htmlspecialchars($tree['tree_name']); ?></h1>
        
        <div class="tree-view-container">
            <div class="tree-sidebar">
                <h2>Add Family Member</h2>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <form method="POST" class="member-form">
                    <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                    
                    <div class="form-group">
                        <label for="full_name">Full Name *</label>
                        <input type="text" id="full_name" name="full_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender">
                            <option value="other">Prefer not to say</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="birth_date">Birth Date</label>
                        <input type="date" id="birth_date" name="birth_date">
                    </div>
                    
                    <div class="form-group">
                        <label for="death_date">Death Date (if applicable)</label>
                        <input type="date" id="death_date" name="death_date">
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">Notes</label>
                        <textarea id="notes" name="notes" rows="3"></textarea>
                    </div>
                    
                    <?php if (!empty($members)): ?>
                        <div class="form-group">
                            <label for="parent_id">Parent (optional)</label>
                            <select id="parent_id" name="parent_id">
                                <option value="">-- Select Parent --</option>
                                <?php foreach ($members as $member): ?>
                                    <option value="<?php echo $member['id']; ?>">
                                        <?php echo htmlspecialchars($member['full_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="spouse_id">Spouse (optional)</label>
                            <select id="spouse_id" name="spouse_id">
                                <option value="">-- Select Spouse --</option>
                                <?php foreach ($members as $member): ?>
                                    <option value="<?php echo $member['id']; ?>">
                                        <?php echo htmlspecialchars($member['full_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>
                    
                    <button type="submit" name="add_member" class="btn btn-primary btn-block">Add Member</button>
                </form>
            </div>
            
            <div class="tree-visualization">
                <h2>Family Tree View</h2>
                <?php if (empty($members)): ?>
                    <div class="empty-state">
                        <p>No family members yet. Add your first member to get started!</p>
                    </div>
                <?php else: ?>
                    <div class="tree-members">
                        <?php foreach ($members as $member): ?>
                            <div class="member-card">
                                <h3><?php echo htmlspecialchars($member['full_name']); ?></h3>
                                <p class="member-gender"><?php echo ucfirst($member['gender']); ?></p>
                                <div class="member-actions">
                                    <a href="/members/view.php?id=<?php echo $member['id']; ?>" class="btn btn-sm btn-primary">View</a>
                                    <a href="/members/edit.php?id=<?php echo $member['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($members)): ?>
                    <div class="tree-actions-footer">
                        <a href="/export/print.php?tree_id=<?php echo $tree_id; ?>" class="btn btn-primary" target="_blank">Print Tree</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
    
    <script src="../assets/js/tree.js"></script>
</body>
</html>
