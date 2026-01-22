<?php
require_once 'includes/config.php';
check_login();
require_once 'includes/header.php';

$user_id = $_SESSION['user_id'];
$is_admin = ($_SESSION['role'] === 'admin');

// If Admin, allow filtering by staff
$view_user_id = $user_id;
if ($is_admin && isset($_GET['staff_id'])) {
    $view_user_id = clean_input($_GET['staff_id']);
}

// Fetch Performance Stats
// Group by Product Category/Name
$sql = "
    SELECT p.name, COUNT(cp.id) as count, SUM(cp.amount) as total_amount 
    FROM customer_products cp
    JOIN products p ON cp.product_id = p.id
    WHERE cp.staff_id = :uid
    GROUP BY p.name
";
$stmt = $pdo->prepare($sql);
$stmt->execute(['uid' => $view_user_id]);
$stats = $stmt->fetchAll();

// Fetch Recent Sales
$sql = "
    SELECT cp.*, c.name as customer_name, p.name as product_name 
    FROM customer_products cp
    JOIN customers c ON cp.customer_id = c.id
    JOIN products p ON cp.product_id = p.id
    WHERE cp.staff_id = :uid
    ORDER BY cp.created_at DESC
";
$stmt = $pdo->prepare($sql);
$stmt->execute(['uid' => $view_user_id]);
$sales = $stmt->fetchAll();

// Fetch Staff List for Admin Filter
$staff_list = [];
if ($is_admin) {
    $stmt = $pdo->query("SELECT id, name FROM staff");
    $staff_list = $stmt->fetchAll();
}
?>

<div class="page-header">
    <h1>Performance & Sales</h1>
    <a href="record_sale.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Record New Sale</a>
</div>

<?php if ($is_admin): ?>
    <div class="card glass-panel">
        <form method="GET" action="" class="filter-form">
            <label>View Performance for:</label>
            <select name="staff_id" onchange="this.form.submit()">
                <?php foreach ($staff_list as $s): ?>
                    <option value="<?php echo $s['id']; ?>" <?php echo ($view_user_id == $s['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($s['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
        </form>
    </div>
<?php endif; ?>

<div class="stats-grid">
    <?php foreach ($stats as $stat): ?>
        <div class="card glass-panel" style="text-align: center; padding: 20px;">
            <h4 style="margin-bottom: 5px; color: var(--text-secondary);">
                <?php echo htmlspecialchars($stat['name']); ?>
            </h4>
            <h2 style="color: var(--primary-color); margin: 0;">
                <?php echo number_format($stat['total_amount'], 2); ?>
            </h2>
            <small>
                <?php echo $stat['count']; ?> closed
            </small>
        </div>
    <?php endforeach; ?>
    <?php if (empty($stats)): ?>
        <div class="card glass-panel" style="grid-column: 1/-1; text-align: center;">No sales recorded yet.</div>
    <?php endif; ?>
</div>

<div class="card glass-panel">
    <h3>Transaction History</h3>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Amount</th>
                    <th>Remarks</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sales as $sale): ?>
                    <tr>
                        <td>
                            <?php echo date('M d, Y', strtotime($sale['created_at'])); ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($sale['customer_name']); ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($sale['product_name']); ?>
                        </td>
                        <td>
                            <?php echo number_format($sale['amount'], 2); ?>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($sale['remarks']); ?>
                        </td>
                        <td><a href="view_receipt.php?id=<?php echo $sale['id']; ?>" class="btn btn-secondary btn-sm"
                                target="_blank"><i class="fa-solid fa-file-invoice"></i> Receipt</a></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($sales)):
                    echo "<tr><td colspan='5' style='text-align:center'>No transactions found</td></tr>";
                endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>