<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Get current page name for active state
$current_page = basename($_SERVER['PHP_SELF']);
// Count Today's Reminders for Header
$header_reminders = 0;
if (isset($_SESSION['user_id'])) {
    $stmt_rem = $pdo->prepare("SELECT COUNT(*) FROM customers WHERE staff_id = :uid AND next_follow_up = :today AND status != 'closed'");
    $stmt_rem->execute(['uid' => $_SESSION['user_id'], 'today' => date('Y-m-d')]);
    $header_reminders = $stmt_rem->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ACCESS CREDIT CO OPERATIVE</title>
    <!-- Use Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <?php if (isset($_SESSION['user_id'])): ?>
        <div class="glass-header">
            <div class="brand">
                <a href="dashboard.php" style="text-decoration: none; color: inherit; display: flex; align-items: center;">
                    <img src="assets/logo.png" alt="Logo" style="height: 40px; margin-right: 12px; border-radius: 50%;">
                    <h3 style="margin:0;">ACCESS CREDIT</h3>
                </a>
            </div>
            <div class="user-menu">
                <a href="reminders.php"
                    style="position: relative; margin-right: 25px; color: var(--text-color); text-decoration: none;">
                    <i class="fa-solid fa-bell" style="font-size: 20px;"></i>
                    <?php if ($header_reminders > 0): ?>
                        <span
                            style="position: absolute; top: -8px; right: -8px; background: var(--danger-color); color: white; border-radius: 50%; width: 18px; height: 18px; font-size: 10px; display: flex; align-items: center; justify-content: center; font-weight: bold; border: 2px solid white;"><?php echo $header_reminders; ?></span>
                    <?php endif; ?>
                </a>
                <span style="font-weight: 500; margin-right: 15px;">Hello,
                    <?php echo htmlspecialchars($_SESSION['name']); ?></span>
                <a href="logout.php" class="btn btn-secondary btn-sm"><i class="fa-solid fa-power-off"></i></a>
            </div>
        </div>

        <div class="app-container">
            <!-- Sidebar -->
            <div class="sidebar">
                <a href="dashboard.php" class="nav-link <?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>Dashboard</span>
                </a>
                <a href="customers.php" class="nav-link <?php echo $current_page == 'customers.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-users"></i>
                    <span>Customers</span>
                </a>
                <a href="products.php" class="nav-link <?php echo $current_page == 'products.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-gem"></i>
                    <span>Products & Schemes</span>
                </a>
                <a href="staff_performance.php"
                    class="nav-link <?php echo $current_page == 'staff_performance.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>Performance</span>
                </a>
                <a href="reminders.php" class="nav-link <?php echo $current_page == 'reminders.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-bell"></i>
                    <span>Reminders</span>
                </a>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="staff.php" class="nav-link <?php echo $current_page == 'staff.php' ? 'active' : ''; ?>">
                        <i class="fa-solid fa-user-tie"></i>
                        <span>Manage Staff</span>
                    </a>
                <?php endif; ?>
            </div>

            <!-- Main Content Area -->
            <div class="main-content">
            <?php endif; ?>