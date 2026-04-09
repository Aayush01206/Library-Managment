<?php
/**
 * Fix Admin Password
 * This script fixes the admin password hash in the database
 */

require_once '../includes/db.php';

// Password hash for 'admin123'
$password_hash = password_hash('admin123', PASSWORD_DEFAULT);

try {
    // Check if admin exists
    $stmt = $pdo->prepare("SELECT id FROM admins WHERE email = ?");
    $stmt->execute(['admin@library.com']);
    $admin = $stmt->fetch();
    
    if ($admin) {
        // Update existing admin password
        $update = $pdo->prepare("UPDATE admins SET password = ? WHERE email = ?");
        $update->execute([$password_hash, 'admin@library.com']);
        echo "Admin password updated successfully!<br>";
    } else {
        // Create new admin
        $insert = $pdo->prepare("INSERT INTO admins (name, email, password) VALUES (?, ?, ?)");
        $insert->execute(['Administrator', 'admin@library.com', $password_hash]);
        echo "Admin user created successfully!<br>";
    }
    
    echo "Email: admin@library.com<br>";
    echo "Password: admin123<br>";
    echo "<a href='../admin/login.php'>Go to Login</a>";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
