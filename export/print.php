<?php
/**
 * Print/Export Family Tree
 */
require_once '../includes/auth_check.php';
require_once '../includes/db.php';
require_once '../includes/helpers.php';

$user_id = $_SESSION['user_id'];
$tree_id = isset($_GET['tree_id']) ? intval($_GET['tree_id']) : 0;

// Verify ownership
if (!user_owns_tree($conn, $user_id, $tree_id)) {
    $_SESSION['error'] = 'Unauthorized access.';
    header("Location: ../dashboard.php");
    exit();
}

// Get tree info
$stmt = mysqli_prepare($conn, "SELECT tree_name FROM trees WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $tree_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$tree = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Get all members
$stmt = mysqli_prepare($conn, "SELECT id, full_name, gender, birth_date, death_date, notes FROM members WHERE tree_id = ? ORDER BY full_name");
mysqli_stmt_bind_param($stmt, "i", $tree_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$members = mysqli_fetch_all($result, MYSQLI_ASSOC);
mysqli_stmt_close($stmt);

// Get all relationships for building the tree structure
$relationships = [];
foreach ($members as $member) {
    $stmt = mysqli_prepare($conn, "SELECT r.relationship_type, m.full_name FROM relationships r JOIN members m ON r.related_member_id = m.id WHERE r.member_id = ? ORDER BY r.relationship_type");
    mysqli_stmt_bind_param($stmt, "i", $member['id']);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $relationships[$member['id']] = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($tree['tree_name']); ?> - Print View</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        @media print {
            @page {
                margin: 1cm;
            }
            body {
                font-size: 12pt;
            }
            .print-header {
                border-bottom: 2px solid #2F80ED;
                padding-bottom: 1rem;
                margin-bottom: 2rem;
            }
            .member-print-card {
                page-break-inside: avoid;
                margin-bottom: 1.5rem;
                border: 1px solid #E0E0E0;
                padding: 1rem;
            }
        }
        .print-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .member-print-card {
            background-color: #ffffff;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border: 2px solid #E0E0E0;
        }
        .member-print-card h3 {
            color: #2F80ED;
            margin-bottom: 0.5rem;
        }
        .print-detail {
            margin: 0.5rem 0;
        }
        .print-detail strong {
            color: #333333;
        }
        .print-relationships {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #E0E0E0;
        }
        .no-print {
            text-align: center;
            margin: 2rem 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="print-header">
            <h1><?php echo htmlspecialchars($tree['tree_name']); ?></h1>
            <p>Generated on <?php echo date('F j, Y'); ?></p>
        </div>
        
        <div class="no-print">
            <button onclick="window.print()" class="btn btn-primary">Print This Page</button>
            <a href="../members/add.php?tree_id=<?php echo $tree_id; ?>" class="btn btn-secondary">Back to Tree</a>
        </div>
        
        <?php if (empty($members)): ?>
            <p>No family members in this tree yet.</p>
        <?php else: ?>
            <?php foreach ($members as $member): ?>
                <div class="member-print-card">
                    <h3><?php echo htmlspecialchars($member['full_name']); ?></h3>
                    
                    <div class="print-detail">
                        <strong>Gender:</strong> <?php echo ucfirst($member['gender']); ?>
                    </div>
                    
                    <div class="print-detail">
                        <strong>Birth Date:</strong> <?php echo format_date($member['birth_date']); ?>
                    </div>
                    
                    <?php if ($member['death_date']): ?>
                        <div class="print-detail">
                            <strong>Death Date:</strong> <?php echo format_date($member['death_date']); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($member['notes']): ?>
                        <div class="print-detail">
                            <strong>Notes:</strong> <?php echo nl2br(htmlspecialchars($member['notes'])); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($relationships[$member['id']])): ?>
                        <div class="print-relationships">
                            <strong>Relationships:</strong>
                            <ul>
                                <?php foreach ($relationships[$member['id']] as $rel): ?>
                                    <li>
                                        <?php echo ucfirst($rel['relationship_type']); ?>: 
                                        <?php echo htmlspecialchars($rel['full_name']); ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</body>
</html>
