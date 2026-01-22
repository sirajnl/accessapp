<?php
require_once 'includes/config.php';
check_login();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $staff_id = $_SESSION['user_id'];

    // Check if customer belongs to this staff (or admin)
    if ($_SESSION['role'] === 'admin') {
        $stmt = $pdo->prepare("DELETE FROM customers WHERE id = :id");
        $stmt->execute(['id' => $id]);
    } else {
        $stmt = $pdo->prepare("DELETE FROM customers WHERE id = :id AND staff_id = :uid");
        $stmt->execute(['id' => $id, 'uid' => $staff_id]);
    }
}

header("Location: customers.php");
exit;
?>