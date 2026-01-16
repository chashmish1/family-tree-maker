<?php
/**
 * View Family Member Profile
 */
require_once '../includes/auth_check.php';
require_once '../includes/db.php';
require_once '../includes/helpers.php';

$user_id = $_SESSION['user_id'];
$member_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get member info with tree details
$stmt = mysqli_prepare($conn, "SELECT m.*, t.id as tree_id, t.user_id, t.tree_name FROM members m JOIN trees t ON m.tree_id = t.id WHERE m.id = ?");
mysqli_stmt_bind_param($stmt, "i", $member_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$member = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Verify ownership
if (!$member || $member['user_id'] != $user_id) {
    $_SESSION['error'] = 'Unauthorized access.';
    header("Location: /dashboard.php");
    exit();
}

// Get relationships
$stmt = mysqli_prepare($conn, "SELECT r.relationship_type, m.id, m.full_name, m.gender FROM relationships r JOIN members m ON r.related_member_id = m.id WHERE r.member_id = ? ORDER BY r.relationship_type, m.full_name");
mysqli_stmt_bind_param($stmt, "i", $member_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$relationships = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);

// Group relationships by type
$parents = [];
$children = [];
$spouses = [];

foreach ($relationships as $rel) {
    if ($rel['relationship_type'] == 'parent') {
        $parents[] = $rel;
    } elseif ($rel['relationship_type'] == 'child') {
        $children[] = $rel;
    } elseif ($rel['relationship_type'] == 'spouse') {
        $spouses[] = $rel;
    }
}

$csrf_token = generate_csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($member['full_name']); ?> - Family Tree Builder</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="/dashboard.php" class="navbar-brand">Family Tree Builder</a>
            <div class="navbar-menu">
                <a href="/members/add.php?tree_id=<?php echo $member['tree_id']; ?>" class="btn btn-secondary">Back to Tree</a>
                <a href="/auth/logout.php" class="btn btn-secondary">Logout</a>
            </div>
        </div>
    </nav>
    
    <main class="container">
        <div class="member-profile">
            <div class="profile-header">
                <h1><?php echo htmlspecialchars($member['full_name']); ?></h1>
                <div class="profile-actions">
                    <a href="/members/edit.php?id=<?php echo $member_id; ?>" class="btn btn-primary">Edit</a>
                    <button class="btn btn-danger" onclick="confirmDeleteMember(<?php echo $member_id; ?>, '<?php echo htmlspecialchars($member['full_name'], ENT_QUOTES); ?>', <?php echo $member['tree_id']; ?>)">Delete</button>
                </div>
            </div>
            
            <div class="profile-details">
                <div class="detail-card">
                    <h2>Personal Information</h2>
                    <div class="detail-row">
                        <span class="detail-label">Gender:</span>
                        <span class="detail-value"><?php echo ucfirst($member['gender']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Birth Date:</span>
                        <span class="detail-value"><?php echo format_date($member['birth_date']); ?></span>
                    </div>
                    <?php if ($member['death_date']): ?>
                        <div class="detail-row">
                            <span class="detail-label">Death Date:</span>
                            <span class="detail-value"><?php echo format_date($member['death_date']); ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if ($member['notes']): ?>
                        <div class="detail-row">
                            <span class="detail-label">Notes:</span>
                            <span class="detail-value"><?php echo nl2br(htmlspecialchars($member['notes'])); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="detail-card">
                    <h2>Family Relationships</h2>
                    
                    <?php if (!empty($parents)): ?>
                        <div class="relationship-group">
                            <h3>Parents</h3>
                            <ul class="relationship-list">
                                <?php foreach ($parents as $parent): ?>
                                    <li>
                                        <a href="/members/view.php?id=<?php echo $parent['id']; ?>">
                                            <?php echo htmlspecialchars($parent['full_name']); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($spouses)): ?>
                        <div class="relationship-group">
                            <h3>Spouse(s)</h3>
                            <ul class="relationship-list">
                                <?php foreach ($spouses as $spouse): ?>
                                    <li>
                                        <a href="/members/view.php?id=<?php echo $spouse['id']; ?>">
                                            <?php echo htmlspecialchars($spouse['full_name']); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($children)): ?>
                        <div class="relationship-group">
                            <h3>Children</h3>
                            <ul class="relationship-list">
                                <?php foreach ($children as $child): ?>
                                    <li>
                                        <a href="/members/view.php?id=<?php echo $child['id']; ?>">
                                            <?php echo htmlspecialchars($child['full_name']); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (empty($parents) && empty($spouses) && empty($children)): ?>
                        <p class="no-relationships">No relationships defined yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <h2>Delete Member</h2>
            <p id="deleteMessage"></p>
            <form method="POST" action="/members/delete.php" id="deleteForm">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <input type="hidden" name="member_id" id="delete_member_id">
                <input type="hidden" name="tree_id" id="delete_tree_id">
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('deleteModal')">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
    
    <script src="../assets/js/tree.js"></script>
</body>
</html>
