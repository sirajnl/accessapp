<?php
// Force error reporting to see the actual error message
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h1>Debug Tool for InfinityFree</h1>";
echo "<p>PHP Version: " . phpversion() . "</p>";

// 1. Check File Structure
echo "<h2>1. Checking File Structure</h2>";
$config_path = __DIR__ . '/includes/config.php';
if (file_exists($config_path)) {
    echo "<p style='color:green'>✅ found includes/config.php</p>";
} else {
    echo "<p style='color:red'>❌ MISSING includes/config.php</p>";
    echo "<p>Current directory: " . __DIR__ . "</p>";
    echo "<p>Files in current dir: <pre>" . print_r(scandir(__DIR__), true) . "</pre></p>";
    die("Stopping here because config is missing.");
}

// 2. Test Connection Manually (Bypassing config.php to isolate issues)
echo "<h2>2. Testing Database Connection Manually</h2>";

// CREDENTIALS FROM YOUR REQUEST
$db_host = 'sql111.infinityfree.com';
$db_user = 'if0_40957954';
$db_pass = 'xBFGMxiazj5';
$db_name = 'if0_40957954_access';

echo "Attempting to connect to <b>$db_host</b> as <b>$db_user</b>...<br>";

try {
    $dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";
    $pdo_test = new PDO($dsn, $db_user, $db_pass);
    $pdo_test->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p style='color:green'>✅ Database Connection SUCCESSFUL!</p>";
} catch (PDOException $e) {
    echo "<p style='color:red'>❌ Database Connection FAILED</p>";
    echo "<p>Error Message: " . $e->getMessage() . "</p>";
}

// 3. Test Config Include
echo "<h2>3. Testing Config Include</h2>";
try {
    require_once 'includes/config.php';
    echo "<p style='color:green'>✅ Config file included without crashing.</p>";
} catch (Throwable $t) {
    echo "<p style='color:red'>❌ Config file caused a crash: " . $t->getMessage() . "</p>";
}

echo "<h3>If you see this, PHP is working!</h3>";
?>