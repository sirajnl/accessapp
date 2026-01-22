<?php
require_once 'includes/config.php';
check_login();
require_once 'includes/header.php';

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Fetch Users Customers
$stmt = $pdo->prepare("SELECT id, name FROM customers WHERE staff_id = :uid ORDER BY name");
$stmt->execute(['uid' => $user_id]);
$customers = $stmt->fetchAll();

// Fetch Products
$stmt = $pdo->query("SELECT id, name FROM products ORDER BY name");
$products = $stmt->fetchAll();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_id = $_POST['customer_id'];
    $product_id = $_POST['product_id'];
    $amount = $_POST['amount'];
    $remarks = clean_input($_POST['remarks']);

    if (empty($customer_id) || empty($product_id) || empty($amount)) {
        $error = "All fields are required.";
    } else {
        $sql = "INSERT INTO customer_products (customer_id, product_id, staff_id, amount, remarks) VALUES (:cid, :pid, :uid, :amt, :rem)";
        $stmt = $pdo->prepare($sql);
        try {
            $stmt->execute([
                'cid' => $customer_id,
                'pid' => $product_id,
                'uid' => $user_id,
                'amt' => $amount,
                'rem' => $remarks
            ]);
            $success = "Sale recorded successfully!";

            // Auto update customer status to closed? Maybe optional.
            // Let's just leave it as is for now.
        } catch (PDOException $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}
?>

<div style="max-width: 600px; margin: 0 auto;">
    <h1>Record New Sale</h1>

    <?php if ($success): ?>
        <div
            style="background: rgba(52, 199, 89, 0.1); color: #34c759; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo $success; ?> <a href="staff_performance.php" style="color: inherit; font-weight: bold;">View
                Performance</a>
        </div>
    <?php endif; ?>

    <div class="card glass-panel">
        <form method="POST" action="">
            <div class="form-group">
                <label>Customer</label>
                <select name="customer_id" required>
                    <option value="">Select Customer</option>
                    <?php foreach ($customers as $c): ?>
                        <option value="<?php echo $c['id']; ?>">
                            <?php echo htmlspecialchars($c['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Product / Scheme</label>
                <select name="product_id" required>
                    <option value="">Select Product</option>
                    <?php foreach ($products as $p): ?>
                        <option value="<?php echo $p['id']; ?>">
                            <?php echo htmlspecialchars($p['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Amount / Value</label>
                <input type="number" name="amount" step="0.01" required>
            </div>

            <div class="form-group">
                <label>Remarks / Notes</label>
                <textarea name="remarks" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Save Record</button>
            <a href="staff_performance.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>