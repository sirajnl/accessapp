<?php
require_once 'includes/config.php';
check_login();
require_once 'includes/header.php';

$user_id = $_SESSION['user_id'];

// Stats Queries
// 1. Total Customers for this staff
$stmt = $pdo->prepare("SELECT COUNT(*) FROM customers WHERE staff_id = :uid");
$stmt->execute(['uid' => $user_id]);
$total_customers = $stmt->fetchColumn();

// 2. Total Closed Deals (from customer_products)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM customer_products WHERE staff_id = :uid");
$stmt->execute(['uid' => $user_id]);
$total_sales = $stmt->fetchColumn();

// 3. Today's Reminders (Next Follow Up = Today)
$today = date('Y-m-d');
$stmt = $pdo->prepare("SELECT COUNT(*) FROM customers WHERE staff_id = :uid AND next_follow_up = :today");
$stmt->execute(['uid' => $user_id, 'today' => $today]);
$todays_reminders = $stmt->fetchColumn();

// 4. Upcoming Reminders (Next 7 days)
$next_week = date('Y-m-d', strtotime('+7 days'));
$stmt = $pdo->prepare("SELECT COUNT(*) FROM customers WHERE staff_id = :uid AND next_follow_up > :today AND next_follow_up <= :next_week");
$stmt->execute(['uid' => $user_id, 'today' => $today, 'next_week' => $next_week]);
$upcoming_reminders = $stmt->fetchColumn();

?>

<div class="page-header">
    <div>
        <h1>Dashboard</h1>
        <p style="color: var(--text-secondary); margin: 0;">Welcome back, let's make today productive.</p>
    </div>
</div>

<div class="stats-grid">
    <div class="card glass-panel">
        <h3 style="color: var(--primary-color); font-size: 36px; margin: 0 0 10px 0;">
            <?php echo $total_customers; ?>
        </h3>
        <span style="color: var(--text-secondary); font-weight: 500;">Total Customers</span>
    </div>
    <div class="card glass-panel">
        <h3 style="color: var(--success-color); font-size: 36px; margin: 0 0 10px 0;">
            <?php echo $total_sales; ?>
        </h3>
        <span style="color: var(--text-secondary); font-weight: 500;">Deals Closed</span>
    </div>
    <div class="card glass-panel">
        <h3 style="color: var(--warning-color); font-size: 36px; margin: 0 0 10px 0;">
            <?php echo $todays_reminders; ?>
        </h3>
        <span style="color: var(--text-secondary); font-weight: 500;">Today's Follow-ups</span>
    </div>
    <div class="card glass-panel">
        <h3 style="color: var(--danger-color); font-size: 36px; margin: 0 0 10px 0;">
            <?php echo $upcoming_reminders; ?>
        </h3>
        <span style="color: var(--text-secondary); font-weight: 500;">Upcoming (7 Days)</span>
    </div>
</div>

<div class="card glass-panel">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Recently Added Customers</h2>
        <a href="customers.php" class="btn btn-secondary btn-sm">View All</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Place</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->prepare("SELECT * FROM customers WHERE staff_id = :uid ORDER BY created_at DESC LIMIT 5");
                $stmt->execute(['uid' => $user_id]);
                $recent_customers = $stmt->fetchAll();

                if (count($recent_customers) > 0) {
                    foreach ($recent_customers as $c) {
                        $status_class = 'status-' . strtolower(str_replace(' ', '_', $c['status']));
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($c['name']) . "</td>";
                        echo "<td>" . htmlspecialchars($c['phone']) . "</td>";
                        echo "<td>" . htmlspecialchars($c['place']) . "</td>";
                        echo "<td><span class='badge {$status_class}'>" . htmlspecialchars($c['status']) . "</span></td>";
                        echo "<td><a href='edit_customer.php?id=" . $c['id'] . "' class='btn btn-secondary btn-sm'><i class='fa-solid fa-pen'></i></a></td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center;'>No customers added yet.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>