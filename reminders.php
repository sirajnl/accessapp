<?php
require_once 'includes/config.php';
check_login();
require_once 'includes/header.php';

$user_id = $_SESSION['user_id'];
$today = date('Y-m-d');

// Fetch Overdue
$stmt = $pdo->prepare("SELECT * FROM customers WHERE staff_id = :uid AND next_follow_up < :today AND status != 'closed' ORDER BY next_follow_up ASC");
$stmt->execute(['uid' => $user_id, 'today' => $today]);
$overdue = $stmt->fetchAll();

// Fetch Today
$stmt = $pdo->prepare("SELECT * FROM customers WHERE staff_id = :uid AND next_follow_up = :today AND status != 'closed'");
$stmt->execute(['uid' => $user_id, 'today' => $today]);
$todays = $stmt->fetchAll();

// Fetch Upcoming (Next 7 Days)
$next_week = date('Y-m-d', strtotime('+7 days'));
$stmt = $pdo->prepare("SELECT * FROM customers WHERE staff_id = :uid AND next_follow_up > :today AND next_follow_up <= :next_week AND status != 'closed' ORDER BY next_follow_up ASC");
$stmt->execute(['uid' => $user_id, 'today' => $today, 'next_week' => $next_week]);
$upcoming = $stmt->fetchAll();

function render_reminder_table($list, $title, $color_class)
{
    if (empty($list))
        return;
    echo "<h3 class='$color_class'>$title (" . count($list) . ")</h3>";
    echo "<div class='card glass-panel' style='padding:0;'><div class='table-container'><table><thead><tr><th>Name</th><th>Phone</th><th>Status</th><th>Note</th><th>Action</th></tr></thead><tbody>";
    foreach ($list as $c) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($c['name']) . "</td>";
        echo "<td>" . htmlspecialchars($c['phone']) . "</td>";
        echo "<td>" . htmlspecialchars($c['status']) . "</td>";
        echo "<td>" . htmlspecialchars($c['feedback']) . "</td>";
        echo "<td>
                <a href='edit_customer.php?id=" . $c['id'] . "' class='btn btn-secondary btn-sm'>Reschedule</a>
                <a href='tel:" . $c['phone'] . "' class='btn btn-primary btn-sm'><i class='fa-solid fa-phone'></i></a>
              </td>";
        echo "</tr>";
    }
    echo "</tbody></table></div></div>";
}
?>

<div class="page-header">
    <h1>Follow-up Reminders</h1>
</div>

<?php
if (empty($overdue) && empty($todays) && empty($upcoming)) {
    echo "<div class='card glass-panel' style='text-align: center; padding: 40px;'><h3>No reminders scheduled.</h3><p>Set a 'Next Follow Up' date when editing a customer to see them here.</p></div>";
} else {
    if (!empty($overdue))
        render_reminder_table($overdue, "Overdue", "text-danger");
    if (!empty($todays))
        render_reminder_table($todays, "Today", "text-warning");
    if (!empty($upcoming))
        render_reminder_table($upcoming, "Upcoming (7 Days)", "text-primary");
}
?>

<style>
    .text-danger {
        color: var(--danger-color);
    }

    .text-warning {
        color: var(--warning-color);
    }

    .text-primary {
        color: var(--primary-color);
    }
</style>

<?php require_once 'includes/footer.php'; ?>