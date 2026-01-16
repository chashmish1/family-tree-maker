<?php
/**
 * Edit Family Member
 */
require_once '../includes/auth_check.php';
require_once '../includes/db.php';
require_once '../includes/helpers.php';

$user_id = $_SESSION['user_id'];
$member_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get member info
$stmt = mysqli_prepare($conn, "SELECT m.*, t.user_id, t.tree_name FROM members m JOIN trees t ON m.tree_id = t.id WHERE m.id = ?");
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

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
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
            $stmt = mysqli_prepare($conn, "UPDATE members SET full_name = ?, gender = ?, birth_date = ?, death_date = ?, notes = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "sssssi", $full_name, $gender, $birth_date, $death_date, $notes, $member_id);
            
            if (mysqli_stmt_execute($stmt)) {
                $success = 'Member updated successfully!';
                // Refresh member data
                $member['full_name'] = $full_name;
                $member['gender'] = $gender;
                $member['birth_date'] = $birth_date;
                $member['death_date'] = $death_date;
                $member['notes'] = $notes;
            } else {
                $error = 'Failed to update member.';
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
    <title>Edit <?php echo htmlspecialchars($member['full_name']); ?> - Family Tree Builder</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="/dashboard.php" class="navbar-brand">Family Tree Builder</a>
            <div class="navbar-menu">
                <a href="/members/view.php?id=<?php echo $member_id; ?>" class="btn btn-secondary">Cancel</a>
                <a href="/auth/logout.php" class="btn btn-secondary">Logout</a>
            </div>
        </div>
    </nav>
    
    <main class="container">
        <h1>Edit Family Member</h1>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <div class="form-container">
            <form method="POST" class="member-form">
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                
                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <input type="text" id="full_name" name="full_name" required 
                           value="<?php echo htmlspecialchars($member['full_name']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="gender">Gender</label>
                    <select id="gender" name="gender">
                        <option value="other" <?php echo $member['gender'] == 'other' ? 'selected' : ''; ?>>Prefer not to say</option>
                        <option value="male" <?php echo $member['gender'] == 'male' ? 'selected' : ''; ?>>Male</option>
                        <option value="female" <?php echo $member['gender'] == 'female' ? 'selected' : ''; ?>>Female</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="birth_date">Birth Date</label>
                    <input type="date" id="birth_date" name="birth_date" 
                           value="<?php echo htmlspecialchars($member['birth_date']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="death_date">Death Date (if applicable)</label>
                    <input type="date" id="death_date" name="death_date" 
                           value="<?php echo htmlspecialchars($member['death_date']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="notes">Notes</label>
                    <textarea id="notes" name="notes" rows="5"><?php echo htmlspecialchars($member['notes']); ?></textarea>
                </div>
                
                <div class="form-actions">
                    <a href="/members/view.php?id=<?php echo $member_id; ?>" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
