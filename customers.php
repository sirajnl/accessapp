<?php
require_once 'includes/config.php';
check_login();
require_once 'includes/header.php';

$user_id = $_SESSION['user_id'];

// Initial Filter Logic
$where_clauses = ["staff_id = :uid"];
$params = ['uid' => $user_id];

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = "%" . clean_input($_GET['search']) . "%";
    $where_clauses[] = "(name LIKE :search OR phone LIKE :search OR place LIKE :search)";
    $params['search'] = $search;
}

if (isset($_GET['status']) && !empty($_GET['status'])) {
    $status = clean_input($_GET['status']);
    $where_clauses[] = "status = :status";
    $params['status'] = $status;
}

$where_sql = implode(" AND ", $where_clauses);
$sql = "SELECT * FROM customers WHERE $where_sql ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$customers = $stmt->fetchAll();
?>

<div class="page-header">
    <h1>Customers</h1>
    <a href="add_customer.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Add Customer</a>
</div>

<div class="card glass-panel">
    <form method="GET" action="" class="filter-form">
        <div style="flex: 1; min-width: 200px;">
            <label>Search Name, Place or Phone</label>
            <input type="text" name="search" placeholder="Enter keywords..."
                value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
        </div>
        <div style="min-width: 150px;">
            <label>Filter by Status</label>
            <select name="status">
                <option value="">All Statuses</option>
                <option value="hot" <?php if (isset($_GET['status']) && $_GET['status'] == 'hot')
                    echo 'selected'; ?>>Hot
                </option>
                <option value="warm" <?php if (isset($_GET['status']) && $_GET['status'] == 'warm')
                    echo 'selected'; ?>>
                    Warm</option>
                <option value="cool" <?php if (isset($_GET['status']) && $_GET['status'] == 'cool')
                    echo 'selected'; ?>>
                    Cool</option>
                <option value="call_back" <?php if (isset($_GET['status']) && $_GET['status'] == 'call_back')
                    echo 'selected'; ?>>Call Back</option>
                <option value="appointment" <?php if (isset($_GET['status']) && $_GET['status'] == 'appointment')
                    echo 'selected'; ?>>Appointment</option>
                <option value="closed" <?php if (isset($_GET['status']) && $_GET['status'] == 'closed')
                    echo 'selected'; ?>>Closed</option>
                <option value="rejected" <?php if (isset($_GET['status']) && $_GET['status'] == 'rejected')
                    echo 'selected'; ?>>Rejected</option>
            </select>
        </div>
        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="customers.php" class="btn btn-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card glass-panel" style="padding: 0;">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Place</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Next Follow Up</th>
                    <th>Connect</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($customers) > 0): ?>
                    <?php foreach ($customers as $c):
                        $status_class = 'status-' . strtolower(str_replace(' ', '_', $c['status']));
                        ?>
                        <tr>
                            <td>
                                <strong>
                                    <?php echo htmlspecialchars($c['name']); ?>
                                </strong><br>
                                <small style="color: var(--text-secondary);">
                                    <?php echo htmlspecialchars($c['feedback']); ?>
                                </small>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($c['place']); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($c['phone']); ?>
                            </td>
                            <td><span class="badge <?php echo $status_class; ?>">
                                    <?php echo htmlspecialchars($c['status']); ?>
                                </span></td>
                            <td>
                                <?php
                                if ($c['next_follow_up']) {
                                    $date = new DateTime($c['next_follow_up']);
                                    echo $date->format('M d, Y');
                                } else {
                                    echo "-";
                                }
                                ?>
                            </td>
                            <td>
                                <a href="tel:<?php echo htmlspecialchars($c['phone']); ?>" class="btn btn-secondary btn-sm"
                                    title="Call"><i class="fa-solid fa-phone"></i></a>
                                <a href="https://wa.me/<?php echo str_replace(['+', ' '], '', htmlspecialchars($c['phone'])); ?>"
                                    target="_blank" class="btn btn-success btn-sm" title="WhatsApp"><i
                                        class="fa-brands fa-whatsapp"></i></a>
                            </td>
                            <td>
                                <a href="edit_customer.php?id=<?php echo $c['id']; ?>" class="btn btn-secondary btn-sm"><i
                                        class="fa-solid fa-pen"></i></a>
                                <a href="delete_customer.php?id=<?php echo $c['id']; ?>"
                                    class="btn btn-danger btn-sm delete-confirm"><i class="fa-solid fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 30px;">
                            No customers found. <a href="add_customer.php" style="color: var(--primary-color);">Add one
                                now?</a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>