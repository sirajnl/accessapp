<?php
require_once 'includes/config.php';

echo "<h2>Database Synchronization Tool</h2>";

try {
    // Check if created_at column exists in customers table
    $stmt = $pdo->query("SHOW COLUMNS FROM customers LIKE 'created_at'");
    $exists = $stmt->fetch();

    if (!$exists) {
        echo "Updating 'customers' table...<br>";
        $pdo->exec("ALTER TABLE customers ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
        echo "✅ Column 'created_at' added to 'customers'.<br>";
    } else {
        echo "✅ Column 'created_at' already exists in 'customers'.<br>";
    }

    // Check staff table
    $stmt = $pdo->query("SHOW COLUMNS FROM staff LIKE 'created_at'");
    if (!$stmt->fetch()) {
        echo "Updating 'staff' table...<br>";
        $pdo->exec("ALTER TABLE staff ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
        echo "✅ Column 'created_at' added to 'staff'.<br>";
    }

    // Check products table
    $stmt = $pdo->query("SHOW COLUMNS FROM products LIKE 'created_at'");
    if (!$stmt->fetch()) {
        echo "Updating 'products' table...<br>";
        $pdo->exec("ALTER TABLE products ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
        echo "✅ Column 'created_at' added to 'products'.<br>";
    }

    // Check customer_products table
    $stmt = $pdo->query("SHOW COLUMNS FROM customer_products LIKE 'created_at'");
    if (!$stmt->fetch()) {
        echo "Updating 'customer_products' table...<br>";
        $pdo->exec("ALTER TABLE customer_products ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
        echo "✅ Column 'created_at' added to 'customer_products'.<br>";
    }

    echo "<h3>DONE! Your database is now up to date.</h3>";
    echo "<a href='dashboard.php'>Go to Dashboard</a>";

} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>