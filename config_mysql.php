<?php
/**
 * Database Configuration for InfinityFree (MySQL)
 * Please fill in the Hostname and Database Name from your control panel
 */

$db_host = 'FILL_MYSQL_HOSTNAME_HERE'; // e.g., sql123.infinityfree.com
$db_user = 'if0_40957954';
$db_pass = 'xBFGMxiazj5';
$db_name = 'FILL_DATABASE_NAME_HERE'; // e.g., if0_40957954_access

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    if (strpos($_SERVER['HTTP_HOST'], 'localhost') !== false || strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false) {
        // Fallback or local dev - ignoring for shared hosting deployment
    }
    echo "<h3>Database Connection Error</h3>";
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