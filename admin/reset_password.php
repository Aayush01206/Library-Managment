<?php
/**
 * Reset Admin Password
 * Run this once to fix the admin password
 */

require_once '../includes/db.php';

// New password hash for 'admin123'
$newHash = '$2y$10$FqJVDyQJhHbmEk0hN.CdF.RhRbKoPVdNlyf5L1fJ69au2r/LkIjfO';

try {
    // Check if admin exists
    $stmt = $pdo->prepare("SELECT id FROM admins WHERE email = ?");
    $stmt->execute(['admin@library.com']);
    $admin = $stmt->fetch();
    
    if ($admin) {
        // Update existing admin password
        $update = $pdo->prepare("UPDATE admins SET password = ? WHERE email = ?");
        $update->execute([$newHash, 'admin@library.com']);
        echo "✓ Admin password updated successfully!<br>";
        echo "Email: admin@library.com<br>";
        echo "Password: admin123<br>";
        echo "<a href='login.php'>Go to Login</a>";
    } else {
        // Create new admin
        $insert = $pdo->prepare("INSERT INTO admins (name, email, password) VALUES (?, ?, ?)");
        $insert->execute(['Administrator', 'admin@library.com', $newHash]);
        echo "✓ Admin user created successfully!<br>";
        echo "Email: admin@library.com<br>";
        echo "Password: admin123<br>";
        echo "<a href='login.php'>Go to Login</a>";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
