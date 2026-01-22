<?php
/**
 * Database Configuration for InfinityFree (MySQL)
 */

$db_host = 'sql111.infinityfree.com';
$db_user = 'if0_40957954';
$db_pass = 'xBFGMxiazj5';
$db_name = 'if0_40957954_access'; // Using the name we are about to create

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<h3>Database Connection Error</h3>";
    echo "Please ensure you have created the database 'if0_40957954_access' in your Control Panel.<br>";
    die("Details: " . $e->getMessage());
}

// Start Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper Function: Check if user is logged in
function check_login()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: index.php");
        exit;
    }
}

// Helper Function: Sanitize Input
function clean_input($data)
{
    if ($data === null)
        return "";
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>