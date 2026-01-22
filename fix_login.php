<?php
require_once 'includes/config.php';

try {
    // New Correct Hash for 'admin123'
    $new_hash = password_hash('admin123', PASSWORD_DEFAULT);

    // First, check if admin exists
    $stmt = $pdo->prepare("SELECT id FROM staff WHERE username = 'admin'");
    $stmt->execute();
    $user = $stmt->fetch();

    if ($user) {
        // Update existing admin
        $stmt = $pdo->prepare("UPDATE staff SET password_hash = ? WHERE username = 'admin'");
        $stmt->execute([$new_hash]);
        echo "✅ Admin password updated to: <strong>admin123</strong><br>";
    } else {
        // Create new admin
        $stmt = $pdo->prepare("INSERT INTO staff (name, username, password_hash, role) VALUES ('Admin', 'admin', ?, 'admin')");
        $stmt->execute([$new_hash]);
        echo "✅ Admin account created with password: <strong>admin123</strong><br>";
    }

    echo "<br><a href='index.php'>Go to Login Page</a>";
} catch (Exception $e) {
    echo "❌ Error fixing login: " . $e->getMessage();
}
?>