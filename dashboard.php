<?php
/**
 * Dashboard - Main hub for user's family trees
 */
require_once 'includes/auth_check.php';
require_once 'includes/db.php';
require_once 'includes/helpers.php';

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Fetch user's trees
$stmt = mysqli_prepare($conn, "SELECT id, tree_name, created_at, updated_at FROM trees WHERE user_id = ? ORDER BY updated_at DESC");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$trees = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);

$csrf_token = generate_csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Family Tree Builder</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="/dashboard.php" class="navbar-brand">Family Tree Builder</a>
            <div class="navbar-menu">
                <span class="navbar-user">Welcome, <?php echo htmlspecialchars($username); ?></span>
                <a href="/auth/logout.php" class="btn btn-secondary">Logout</a>
            </div>
        </div>
    </nav>
    
    <main class="container">
        <div class="dashboard-header">
            <h1>My Family Trees</h1>
            <button class="btn btn-primary" onclick="showCreateTreeModal()">Create New Tree</button>
        </div>
        
        <?php if (empty($trees)): ?>
            <div class="empty-state">
                <h2>No family trees yet</h2>
                <p>Create your first family tree to get started</p>
                <button class="btn btn-primary" onclick="showCreateTreeModal()">Create Your First Tree</button>
            </div>
        <?php else: ?>
            <div class="tree-grid">
                <?php foreach ($trees as $tree): ?>
                    <div class="tree-card">
                        <h3><?php echo htmlspecialchars($tree['tree_name']); ?></h3>
                        <p class="tree-meta">
                            Created: <?php echo format_date($tree['created_at']); ?><br>
                            Updated: <?php echo format_date($tree['updated_at']); ?>
                        </p>
                        <div class="tree-actions">
                            <a href="/members/add.php?tree_id=<?php echo $tree['id']; ?>" class="btn btn-primary">Open Tree</a>
                            <button class="btn btn-secondary" onclick="showEditTreeModal(<?php echo $tree['id']; ?>, '<?php echo htmlspecialchars($tree['tree_name'], ENT_QUOTES); ?>')">Rename</button>
                            <button class="btn btn-danger" onclick="confirmDeleteTree(<?php echo $tree['id']; ?>, '<?php echo htmlspecialchars($tree['tree_name'], ENT_QUOTES); ?>')">Delete</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
    
    <!-- Create Tree Modal -->
    <div id="createTreeModal" class="modal">
        <div class="modal-content">
            <h2>Create New Family Tree</h2>
            <form method="POST" action="/trees/create.php">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <div class="form-group">
                    <label for="tree_name">Tree Name</label>
                    <input type="text" id="tree_name" name="tree_name" required placeholder="e.g., Smith Family Tree">
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('createTreeModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Edit Tree Modal -->
    <div id="editTreeModal" class="modal">
        <div class="modal-content">
            <h2>Rename Family Tree</h2>
            <form method="POST" action="/trees/edit.php">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                <input type="hidden" id="edit_tree_id" name="tree_id">
                <div class="form-group">
                    <label for="edit_tree_name">Tree Name</label>
                    <input type="text" id="edit_tree_name" name="tree_name" required>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('editTreeModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
    
    <script src="assets/js/tree.js"></script>
</body>
</html>
