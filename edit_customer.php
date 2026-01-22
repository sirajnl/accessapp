<?php
require_once 'includes/config.php';
check_login();
require_once 'includes/header.php';

$error = '';
$success = '';

if (!isset($_GET['id'])) {
    header("Location: customers.php");
    exit;
}

$id = $_GET['id'];
$staff_id = $_SESSION['user_id'];

// Initial Fetch
$stmt = $pdo->prepare("SELECT * FROM customers WHERE id = :id AND staff_id = :uid");
$stmt->execute(['id' => $id, 'uid' => $staff_id]);
$customer = $stmt->fetch();

if (!$customer) {
    echo "Customer not found or access denied.";
    require_once 'includes/footer.php';
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = strtoupper(clean_input($_POST['name']));
    $place = strtoupper(clean_input($_POST['place']));
    $phone = clean_input($_POST['phone']);
    $status = clean_input($_POST['status']);
    $feedback = clean_input($_POST['feedback']);
    $next_follow_up = !empty($_POST['next_follow_up']) ? $_POST['next_follow_up'] : NULL;

    if (empty($name) || empty($phone)) {
        $error = "Name and Phone Number are required.";
    } else {
        $sql = "UPDATE customers SET name=:name, place=:place, phone=:phone, status=:status, feedback=:feedback, next_follow_up=:next_follow_up WHERE id=:id AND staff_id=:staff_id";
        $stmt = $pdo->prepare($sql);
        try {
            $stmt->execute([
                'name' => $name,
                'place' => $place,
                'phone' => $phone,
                'status' => $status,
                'feedback' => $feedback,
                'next_follow_up' => $next_follow_up,
                'id' => $id,
                'staff_id' => $staff_id
            ]);
            $success = "Customer updated successfully!";
            // Refresh logic
            $stmt = $pdo->prepare("SELECT * FROM customers WHERE id = :id");
            $stmt->execute(['id' => $id]);
            $customer = $stmt->fetch();
        } catch (PDOException $e) {
            $error = "Error updating customer: " . $e->getMessage();
        }
    }
}
?>

<div style="max-width: 600px; margin: 0 auto;">
    <h1 style="margin-bottom: 24px;">Edit Customer</h1>

    <?php if ($error): ?>
        <div
            style="background: rgba(255, 59, 48, 0.1); color: #ff3b30; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div
            style="background: rgba(52, 199, 89, 0.1); color: #34c759; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            <?php echo $success; ?> <a href="customers.php" style="color: inherit; font-weight: bold;">Back to List</a>
        </div>
    <?php endif; ?>

    <div class="card glass-panel">
        <form method="POST" action="">
            <div class="form-group">
                <label>Customer Name *</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($customer['name']); ?>" required>
            </div>

            <div class="form-group">
                <label>Phone Number *</label>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($customer['phone']); ?>" required>
            </div>

            <div class="form-group">
                <label>Place</label>
                <input type="text" name="place" value="<?php echo htmlspecialchars($customer['place']); ?>">
            </div>

            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <?php
                    $statuses = ['cool', 'hot', 'warm', 'call_back', 'appointment', 'closed', 'rejected'];
                    foreach ($statuses as $s) {
                        $selected = ($customer['status'] == $s) ? 'selected' : '';
                        $nicename = ucwords(str_replace('_', ' ', $s));
                        echo "<option value='$s' $selected>$nicename</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>Feedback / Notes</label>
                <textarea name="feedback" rows="3"><?php echo htmlspecialchars($customer['feedback']); ?></textarea>
            </div>

            <div class="form-group">
                <label>Next Follow Up Date</label>
                <input type="date" name="next_follow_up" value="<?php echo $customer['next_follow_up']; ?>">
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary">Update Customer</button>
                <a href="customers.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>