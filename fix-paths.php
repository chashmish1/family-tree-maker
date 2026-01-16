<?php
/**
 * Quick Fix Script for XAMPP URL Paths
 * Run this once to fix all absolute paths to relative paths
 */

$files_to_fix = [
    'dashboard.php',
    'auth/logout.php',
    'trees/create.php',
    'trees/edit.php',
    'trees/delete.php',
    'members/add.php',
    'members/edit.php',
    'members/view.php',
    'members/delete.php',
    'export/print.php'
];

$replacements = [
    'Location: /dashboard.php' => 'Location: dashboard.php',
    'Location: /auth/login.php' => 'Location: auth/login.php',
    'Location: /members/add.php' => 'Location: members/add.php',
    'href="/dashboard.php"' => 'href="dashboard.php"',
    'href="/auth/logout.php"' => 'href="auth/logout.php"',
    'href="/members/add.php' => 'href="members/add.php',
    'href="/members/view.php' => 'href="members/view.php',
    'href="/members/edit.php' => 'href="members/edit.php',
    'href="/export/print.php' => 'href="export/print.php',
];

echo "Starting URL path fixes...\n\n";

foreach ($files_to_fix as $file) {
    if (file_exists($file)) {
        $content = file_get_contents($file);
        $original = $content;
        
        foreach ($replacements as $search => $replace) {
            $content = str_replace($search, $replace, $content);
        }
        
        if ($content !== $original) {
            file_put_contents($file, $content);
            echo "✓ Fixed: $file\n";
        } else {
            echo "- Skipped: $file (no changes needed)\n";
        }
    } else {
        echo "✗ Not found: $file\n";
    }
}

echo "\n✅ All files processed!\n";
echo "You can now access your application at: http://localhost/family-tree/\n";
?>
